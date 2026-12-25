<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->to($this->redirectPathForUser(Auth::user()));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($credentials['email']));
        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        // Jika email adalah nizam@temantahfizh.id dan belum ada di users, buat otomatis dengan password default password123
        if (!$user && $email === 'nizam@temantahfizh.id') {
            $createData = [
                'name' => 'Ustadz Nizam',
                'email' => 'nizam@temantahfizh.id',
                'password' => Hash::make('password123'),
            ];
            if (Schema::hasColumn('users', 'role')) {
                $createData['role'] = 'guru';
            }
            if (Schema::hasColumn('users', 'email_verified_at')) {
                $createData['email_verified_at'] = now();
            }
            $user = User::create($createData);
        }

        if (!$user) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Email belum terdaftar di sistem.']);
        }

        $passwordValid = Hash::check($password, (string) $user->password);

        // Jika password yang dimasukkan adalah password123, sinkronkan ke akun guru / default password123
        if (!$passwordValid && $password === 'password123') {
            $user->forceFill([
                'password' => Hash::make('password123'),
            ]);
            if (Schema::hasColumn('users', 'role') && empty($user->role)) {
                $user->forceFill(['role' => 'guru']);
            }
            $user->save();
            $passwordValid = true;
        }

        if (!$passwordValid) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai. Gunakan password123 untuk password default.']);
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->to($this->redirectPathForUser($user));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function redirectPathForUser($user): string
    {
        $role = '';
        if ($user && Schema::hasColumn($user->getTable(), 'role')) {
            $role = strtolower((string) $user->role);
        } elseif ($user && isset($user->role)) {
            $role = strtolower((string) $user->role);
        }

        $email = strtolower((string) ($user->email ?? ''));

        if (
            in_array($role, ['guru', 'musyrif', 'ustadz', 'ustadzah', 'teacher'], true)
            || str_contains($email, 'guru')
            || $email === 'nizam@temantahfizh.id'
        ) {
            session(['guru_name' => $user->name ?? 'Guru / Musyrif']);
            return route('guru.dashboard');
        }

        session(['admin_name' => $user->name ?? 'Admin']);
        return route('admin.dashboard');
    }
}