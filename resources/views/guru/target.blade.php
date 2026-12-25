@extends('layouts.guru')

@section('title', 'Target Hafalan')
@section('page_title', 'Target Hafalan')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
        <h2 class="text-base font-bold text-navy-900">Target Hafalan Santri Binaan</h2>
        <p class="text-xs text-slate-500 mt-0.5">Evaluasi pencapaian target hafalan per santri berdasarkan juz dan batas waktu semester.</p>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 space-y-4">
        <div>
            <div class="flex items-center justify-between text-xs font-semibold mb-1.5">
                <span class="text-navy-900">Muhammad Ali — Target 1 Juz (Juz 30)</span>
                <span class="text-emerald-600">90% (27/30 ayat terakhir mutqin)</span>
            </div>
            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-emerald-500 rounded-full" style="width: 90%"></div>
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between text-xs font-semibold mb-1.5">
                <span class="text-navy-900">Salman Al-Farisi — Target 1 Juz (Juz 30)</span>
                <span class="text-emerald-600">78%</span>
            </div>
            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-emerald-500 rounded-full" style="width: 78%"></div>
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between text-xs font-semibold mb-1.5">
                <span class="text-navy-900">Bilal Rabah — Target 2 Juz (Juz 29–30)</span>
                <span class="text-amber-600">65%</span>
            </div>
            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-amber-500 rounded-full" style="width: 65%"></div>
            </div>
        </div>
    </div>
</div>
@endsection