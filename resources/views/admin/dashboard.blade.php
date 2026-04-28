@extends('layouts.admin')

@section('content')
{{-- Header --}}
<div class="mb-8">
    <h1 class="text-2xl font-semibold text-slate-900">Dashboard</h1>
    <p class="text-slate-500 text-sm mt-1">Selamat datang kembali, <span class="text-indigo-600 font-medium">{{ auth()->user()->name }}</span></p>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-4 gap-5 mb-8">
    @php
    $stats = [
        ['label' => 'Total Pengaduan', 'value' => $total,    'color' => 'indigo', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ['label' => 'Pending',         'value' => $pending,  'color' => 'amber',  'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label' => 'Diproses',        'value' => $diproses, 'color' => 'blue',   'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
        ['label' => 'Selesai',         'value' => $selesai,  'color' => 'emerald','icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
    @endphp

    @foreach($stats as $s)
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-medium text-slate-500 uppercase tracking-wide">{{ $s['label'] }}</span>
            <div class="w-9 h-9 bg-{{ $s['color'] }}-50 rounded-xl flex items-center justify-center">
                <svg class="w-4 h-4 text-{{ $s['color'] }}-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s['icon'] }}"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-slate-900">{{ $s['value'] }}</p>
    </div>
    @endforeach
</div>

{{-- Quick Action --}}
<div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl p-6 text-white">
    <h3 class="font-semibold text-lg mb-1">Kelola Pengaduan</h3>
    <p class="text-indigo-200 text-sm mb-4">Tinjau dan perbarui status semua pengaduan yang masuk.</p>
    <a href="{{ route('admin.pengaduan.index') }}"
       class="inline-flex items-center gap-2 bg-white text-indigo-600 text-sm font-semibold px-4 py-2 rounded-lg hover:bg-indigo-50 transition">
        Lihat Semua Pengaduan
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
        </svg>
    </a>
</div>
@endsection