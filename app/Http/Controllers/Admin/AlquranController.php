<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class AlquranController extends Controller
{
    public function index()
    {
        $surahs = Cache::remember('data_alquran_114', 86400, function () {
            $response = Http::get('https://equran.id/api/v2/surat');

            if ($response->successful()) {
                return $response->json()['data'] ?? [];
            }

            return [];
        });

        return view('admin.data-alquran.index', compact('surahs'));
    }
}