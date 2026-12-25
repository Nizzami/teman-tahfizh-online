<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminLoggedIn
{
    public function handle(Request $request, Closure $next): Response
    {
        $isLoggedIn = $request->session()->get('admin_logged_in') === true;
        $userId = $request->session()->get('admin_user_id');

        if (! $isLoggedIn || ! $userId) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Silakan login terlebih dahulu untuk mengakses panel admin.',
                ]);
        }

        $user = User::find($userId);

        if (! $user || $user->role !== 'admin') {
            $request->session()->forget([
                'admin_logged_in',
                'admin_user_id',
                'admin_name',
                'admin_email',
            ]);

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Sesi tidak valid atau akun tidak memiliki hak akses admin.',
                ]);
        }

        $request->attributes->set('admin_user', $user);

        return $next($request);
    }
}