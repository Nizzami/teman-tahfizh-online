<?php

namespace App\Http\Middleware;

use App\Models\SantriProfile;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSantriLoggedIn
{
    public function handle(Request $request, Closure $next): Response
    {
        $userId = $request->session()->get('santri_user_id');
        $profileId = $request->session()->get('santri_profile_id');

        if (
            $request->session()->get('santri_logged_in') !== true
            || !$userId
            || !$profileId
        ) {
            return redirect()->route('login');
        }

        $user = User::find($userId);

        $profil = SantriProfile::where('id', $profileId)
            ->where('user_id', $userId)
            ->first();

        if (!$user || $user->role !== 'santri' || !$profil) {
            $request->session()->forget([
                'santri_logged_in',
                'santri_user_id',
                'santri_profile_id',
                'santri_name',
            ]);

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Santri tidak valid. Silakan login kembali.']);
        }

        $request->attributes->set('santri_user', $user);
        $request->attributes->set('santri_profile', $profil);

        return $next($request);
    }
}
