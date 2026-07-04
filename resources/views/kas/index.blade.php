@extends('layouts.dashboard')

@section('title', 'Periode Kas')
@section('page-title', 'Manajemen Periode Kas')
@section('page-subtitle', 'Daftar semua periode anggaran kas perusahaan')

@section('content')

{{-- Header Section --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Periode Anggaran Kas</h2>
        <p class="text-sm text-slate-500 mt-0.5">Kelola & pantau setiap periode iuran kas anggota perusahaan.</p>
    </div>
    <div class="flex items-center gap-3">
        <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-600 shadow-sm">
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
            </svg>
            <span>{{ $periods->count() }} periode</span>
        </div>
        <button onclick="openPeriodModal()"
                class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-sm transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Periode
        </button>
    </div>
</div>

{{-- Periods Grid --}}
@if($periods->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-20 text-center">
        <div class="w-16 h-16 mx-auto mb-4 bg-slate-100 rounded-2xl flex items-center justify-center">
            <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
        <p class="text-slate-500 text-base font-medium">Belum ada periode kas</p>
        <p class="text-slate-400 text-sm mt-1">Tambahkan periode kas melalui panel administrasi.</p>
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        @foreach($periods as $period)
            @php
                $totalMembers = $period->paid_count + $period->unpaid_count;
                $paidPercent  = $totalMembers > 0 ? round(($period->paid_count / $totalMembers) * 100) : 0;
                $totalCollected = $period->paid_count * (float) $period->amount_due;
            @endphp

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-indigo-200 transition-all duration-200 overflow-hidden group">

                {{-- Card Top Band --}}
                <div class="h-1.5 {{ $period->is_active ? 'bg-gradient-to-r from-indigo-500 to-indigo-300' : 'bg-gradient-to-r from-slate-400 to-slate-300' }}"></div>

                <div class="p-5">
                    {{-- Header row --}}
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                @if($period->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">
                                        <span class="w-1.5 h-1.5 bg-slate-400 rounded-full"></span>
                                        Selesai
                                    </span>
                                @endif
                            </div>
                            <h3 class="text-base font-bold text-slate-800 truncate group-hover:text-indigo-700 transition-colors">{{ $period->name }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $period->start_date->format('d M Y') }} – {{ $period->end_date->format('d M Y') }}
                            </p>
                        </div>
                        <div class="text-right flex-shrink-0 ml-4">
                            <p class="text-xs text-slate-500 font-medium">Iuran / Orang</p>
                            <p class="text-lg font-bold text-indigo-600">Rp {{ number_format($period->amount_due, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="mb-4">
                        <div class="flex justify-between items-center mb-1.5">
                            <span class="text-xs text-slate-500 font-medium">Progres Pembayaran</span>
                            <span class="text-xs font-bold {{ $paidPercent >= 80 ? 'text-emerald-600' : ($paidPercent >= 50 ? 'text-amber-600' : 'text-red-500') }}">{{ $paidPercent }}%</span>
                        </div>
                        <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-700 ease-out
                                {{ $paidPercent >= 80 ? 'bg-gradient-to-r from-emerald-400 to-emerald-500' : ($paidPercent >= 50 ? 'bg-gradient-to-r from-amber-400 to-amber-500' : 'bg-gradient-to-r from-red-400 to-red-500') }}"
                                 style="width: {{ $paidPercent }}%"></div>
                        </div>
                    </div>

                    {{-- Stats Row --}}
                    <div class="grid grid-cols-3 gap-3 mb-5">
                        <div class="text-center bg-slate-50 rounded-xl p-2.5">
                            <p class="text-xl font-bold text-slate-800">{{ $totalMembers }}</p>
                            <p class="text-xs text-slate-500">Total</p>
                        </div>
                        <div class="text-center bg-emerald-50 rounded-xl p-2.5">
                            <p class="text-xl font-bold text-emerald-600">{{ $period->paid_count }}</p>
                            <p class="text-xs text-emerald-600">Lunas</p>
                        </div>
                        <div class="text-center bg-red-50 rounded-xl p-2.5">
                            <p class="text-xl font-bold text-red-500">{{ $period->unpaid_count }}</p>
                            <p class="text-xs text-red-400">Menunggak</p>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <div>
                            <p class="text-xs text-slate-500">Terkumpul</p>
                            <p class="text-sm font-bold text-emerald-600">Rp {{ number_format($totalCollected, 0, ',', '.') }}</p>
                        </div>
                        <a href="{{ route('kas.show', $period->id) }}"
                           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-sm shadow-indigo-200 hover:shadow-indigo-300 transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
@endforeach
    </div>
@endif

{{-- Modal Tambah Periode --}}
<div id="periodModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closePeriodModal()"></div>
    <div class="relative w-full max-w-sm bg-white rounded-2xl shadow-2xl overflow-hidden z-10">
        <form method="POST" action="{{ route('kas.storePeriod') }}">
            @csrf
            <div class="saldo-gradient px-6 py-4 text-white">
                <h3 class="font-bold">Tambah Periode Kas Baru</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Nama Periode (Contoh: Juli 2026)</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Tgl Mulai</label>
                        <input type="date" name="start_date" required class="w-full px-3 py-2 text-sm border rounded-xl focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Tgl Selesai</label>
                        <input type="date" name="end_date" required class="w-full px-3 py-2 text-sm border rounded-xl focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Jumlah Iuran / Anggota (Rp)</label>
                    <input type="number" name="amount_due" required min="1" class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500 text-lg font-bold text-indigo-700">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" class="w-4 h-4 text-indigo-600 rounded">
                    <label for="is_active" class="text-sm font-semibold text-slate-700 cursor-pointer">Jadikan Periode Aktif</label>
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 flex justify-end gap-3 rounded-b-2xl">
                <button type="button" onclick="closePeriodModal()" class="px-4 py-2 text-sm bg-white border rounded-xl hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 text-sm text-white bg-indigo-600 rounded-xl hover:bg-indigo-700">Simpan Periode</button>
            </div>
        </form>
    </div>
</div>
<script>
    function openPeriodModal() { document.getElementById('periodModal').classList.replace('hidden', 'flex'); }
    function closePeriodModal() { document.getElementById('periodModal').classList.replace('flex', 'hidden'); }
</script>

@endsection
