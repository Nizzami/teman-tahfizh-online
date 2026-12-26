<?php

namespace App\Http\Middleware;

use App\Models\GuruProfile;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGuruLoggedIn
{
    public function handle(Request $request, Closure $next): Response
    {
        $isLoggedIn = $request->session()->get('guru_logged_in') === true;
        $userId = $request->session()->get('guru_user_id');

        if (! $isLoggedIn || ! $userId) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Silakan login terlebih dahulu untuk mengakses panel guru.',
                ]);
        }

        $user = User::find($userId);

        if (! $user) {
            $this->clearGuruSession($request);

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Sesi guru tidak valid. Silakan login kembali.',
                ]);
        }

        // Samakan aturan role dengan AuthController.
        $role = strtolower(trim((string) $user->role));
        $email = strtolower(trim((string) $user->email));

        $allowedRoles = [
            'guru',
            'musyrif',
            'ustadz',
            'ustadzah',
            'teacher',
        ];

        $isGuru = in_array($role, $allowedRoles, true)
            || str_contains($email, 'guru')
            || $email === 'nizam@temantahfizh.id';

        if (! $isGuru) {
            $this->clearGuruSession($request);

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Akun tidak memiliki hak akses guru.',
                ]);
        }

        $guruProfile = GuruProfile::where('user_id', $user->id)->first();

        $request->attributes->set('guru_user', $user);
        $request->attributes->set('guru_profile', $guruProfile);

        return $next($request);
    }

    private function clearGuruSession(Request $request): void
    {
        $request->session()->forget([
            'guru_logged_in',
            'guru_user_id',
            'guru_profile_id',
            'guru_name',
            'guru_email',
        ]);
    }
}
