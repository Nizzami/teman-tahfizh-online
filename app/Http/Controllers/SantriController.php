<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\SantriProfile;
use Illuminate\Http\Request;

class SantriController extends Controller
{
    private function getProfil(Request $request): SantriProfile
    {
        return $request->attributes->get('santri_profile');
    }

    public function dashboard(Request $request)
    {
        $profil = $this->getProfil($request);

        $totalSetoran = $profil->setoranHafalans()->count();
        $totalMurajaah = $profil->murajaahs()->count();

        $setoranTerbaru = $profil->setoranHafalans()
            ->latest()
            ->take(5)
            ->get();

        $murajaahTerbaru = $profil->murajaahs()
            ->latest()
            ->take(5)
            ->get();

        return view('santri.dashboard', compact(
            'profil',
            'totalSetoran',
            'totalMurajaah',
            'setoranTerbaru',
            'murajaahTerbaru'
        ));
    }

    public function hafalan(Request $request)
    {
        $profil = $this->getProfil($request);

        $setorans = $profil->setoranHafalans()
            ->latest()
            ->paginate(15);

        return view('santri.hafalan', compact('profil', 'setorans'));
    }

    public function murajaah(Request $request)
    {
        $profil = $this->getProfil($request);

        $murajaahs = $profil->murajaahs()
            ->latest()
            ->paginate(15);

        return view('santri.murajaah', compact('profil', 'murajaahs'));
    }

    public function jadwal(Request $request)
    {
        $profil = $this->getProfil($request);

        $profil->load('kelasTahfizh');

        $jadwals = collect();

        if ($profil->kelas_tahfizh_id || $profil->guru_profile_id) {
            $jadwals = Jadwal::query()
                ->where(function ($query) use ($profil) {
                    if ($profil->kelas_tahfizh_id) {
                        $query->where('kelas_tahfizh_id', $profil->kelas_tahfizh_id);
                    }

                    if ($profil->guru_profile_id) {
                        if ($profil->kelas_tahfizh_id) {
                            $query->orWhere('guru_profile_id', $profil->guru_profile_id);
                        } else {
                            $query->where('guru_profile_id', $profil->guru_profile_id);
                        }
                    }
                })
                ->orderByRaw("FIELD(LOWER(TRIM(hari)), 'ahad', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu')")
                ->orderBy('jam')
                ->get();
        }

        return view('santri.jadwal', compact('profil', 'jadwals'));
    }

    public function updateFoto(Request $request)
    {
        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $profil = $this->getProfil($request);

        $path = $request->file('foto')->store('foto-santri', 'public');

        if ($profil->foto) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($profil->foto);
        }

        $profil->update([
            'foto' => $path,
        ]);

        return redirect()->route('santri.profil')
            ->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function profil(Request $request)
    {
        $profil = $this->getProfil($request);

        $profil->load([
            'user',
            'kelasTahfizh',
            'guruProfile.user',
        ]);

        return view('santri.profil', compact('profil'));
    }
}
