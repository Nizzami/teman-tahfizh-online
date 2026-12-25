@extends('layouts.admin')

@section('title', $title ?? 'Halaman Admin')
@section('page_title', $title ?? 'Halaman Admin')

@section('content')
<div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 text-center space-y-3">
    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
        Tahap Pengembangan UI
    </span>
    <h2 class="text-lg font-bold text-navy-900">{{ $title ?? 'Modul Admin' }}</h2>
    <p class="text-sm text-slate-500 max-w-md mx-auto">
        Kerangka layout dan navigasi sidebar untuk halaman ini sudah aktif. Struktur konten spesifik siap disusun pada tahap berikutnya.
    </p>
</div>
@endsection