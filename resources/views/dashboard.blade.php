@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Keuangan')
@section('page-subtitle', 'Ringkasan saldo & aktivitas kas perusahaan')

@section('content')

{{-- ╔══════════════════════════════════════════════════════════════════╗
     ║  STATS CARDS ROW                                                ║
     ╚══════════════════════════════════════════════════════════════════╝ --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5 mb-7">

    {{-- Saldo Saat Ini --}}
    <div class="col-span-1 md:col-span-2 xl:col-span-2 relative overflow-hidden rounded-2xl saldo-gradient text-white p-6 shadow-xl shadow-indigo-900/30">
        <div class="absolute -top-6 -right-6 w-32 h-32 bg-white/10 rounded-full blur-xl"></div>
        <div class="absolute -bottom-8 -left-4 w-40 h-40 bg-white/5 rounded-full blur-2xl"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-indigo-200">Total Saldo Kas</span>
                </div>
                <span class="bg-white/20 text-white text-xs font-semibold px-2.5 py-1 rounded-full">Aktif</span>
            </div>
            <p class="text-4xl font-bold tracking-tight mb-1">
                Rp {{ number_format($currentBalance, 0, ',', '.') }}
            </p>
            <p class="text-indigo-200 text-sm">Pemasukan – Pengeluaran (semua waktu)</p>
        </div>
    </div>

    {{-- Total Pemasukan --}}
    <div class="rounded-2xl income-gradient text-white p-5 shadow-lg shadow-emerald-900/20 relative overflow-hidden">
        <div class="absolute -top-4 -right-4 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                    </svg>
                </div>
                <span class="text-emerald-200 text-xs font-medium">Semua Waktu</span>
            </div>
            <p class="text-2xl font-bold mb-0.5">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
            <p class="text-emerald-200 text-sm font-medium">Total Pemasukan</p>
            <div class="mt-3 pt-3 border-t border-white/20">
                <p class="text-xs text-emerald-200">Bulan ini: <span class="font-semibold text-white">Rp {{ number_format($thisMonthIncome, 0, ',', '.') }}</span></p>
            </div>
        </div>
    </div>

    {{-- Total Pengeluaran --}}
    <div class="rounded-2xl expense-gradient text-white p-5 shadow-lg shadow-red-900/20 relative overflow-hidden">
        <div class="absolute -top-4 -right-4 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                    </svg>
                </div>
                <span class="text-red-200 text-xs font-medium">Semua Waktu</span>
            </div>
            <p class="text-2xl font-bold mb-0.5">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
            <p class="text-red-200 text-sm font-medium">Total Pengeluaran</p>
            <div class="mt-3 pt-3 border-t border-white/20">
                <p class="text-xs text-red-200">Bulan ini: <span class="font-semibold text-white">Rp {{ number_format($thisMonthExpense, 0, ',', '.') }}</span></p>
            </div>
        </div>
    </div>
</div>

{{-- ╔══════════════════════════════════════════════════════════════════╗
     ║  COMPANY PROFILE CARD + QUICK STATS                            ║
     ╚══════════════════════════════════════════════════════════════════╝ --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-7">

    {{-- Company Profile Card --}}
    <div class="xl:col-span-1 bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        {{-- Header Gradient --}}
        <div class="h-24 saldo-gradient relative">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2240%22 height=%2240%22 viewBox=%220 0 40 40%22%3E%3Cg fill=%22%23ffffff%22 fill-opacity=%220.07%22%3E%3Ccircle cx=%2220%22 cy=%2220%22 r=%2210%22/%3E%3C/g%3E%3C/svg%3E')] opacity-60"></div>
        </div>

        {{-- Logo Circle --}}
        <div class="flex justify-center -mt-10 mb-2 relative z-10">
            <div class="w-20 h-20 rounded-2xl bg-white border-4 border-white shadow-xl flex items-center justify-center overflow-hidden p-1.5">
                <img src="{{ asset('logo/karakter-logo.png') }}" alt="Maskot IRDIVE" class="w-full h-full object-contain">
            </div>
        </div>

        {{-- Info --}}
        <div class="px-5 pb-5 text-center">
            <h2 class="text-lg font-bold text-slate-800 mb-0.5">{{ $company['name'] }}</h2>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700 mb-3">
                {{ $company['division'] }}
            </span>
            <p class="text-sm text-slate-500 leading-relaxed mb-4">{{ $company['description'] }}</p>

            <div class="space-y-2.5 text-left border-t border-slate-100 pt-4">
                {{-- Address --}}
                <div class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $company['address'] }}</p>
                </div>
                {{-- Instagram --}}
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8a6 6 0 0 1-6 6 6 6 0 0 1-6-6 6 6 0 0 1 6-6 6 6 0 0 1 6 6zM2 8a6 6 0 0 1 6-6 6 6 0 0 1 6 6 6 6 0 0 1-6 6 6 6 0 0 1-6-6z" />
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                    </svg>
                    <a href="https://www.instagram.com/irdive.tech?igsh=ZzBxMmtqampwaGFl" target="_blank" class="text-xs text-indigo-600 hover:text-indigo-800 transition-colors">irdive.tech</a>
                </div>
                {{-- TikTok --}}
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93v7.2c0 1.63-.52 3.19-1.48 4.41-1.43 1.83-3.79 2.72-6.05 2.21-1.77-.4-3.23-1.66-3.95-3.32-.73-1.67-.62-3.66.29-5.23 1.35-2.34 4.09-3.52 6.69-2.91v4.06c-.82-.26-1.78-.2-2.48.33-.7.54-1.02 1.45-.87 2.3.16.89.92 1.6 1.84 1.65 1.25.07 2.41-.83 2.54-2.08V.02z"/>
                    </svg>
                    <a href="https://www.tiktok.com/@irdive.tech?_r=1&_t=ZS-97cPQxKmkCK" target="_blank" class="text-xs text-indigo-600 hover:text-indigo-800 transition-colors">irdive tech</a>
                </div>
                {{-- Website --}}
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                    <p class="text-xs text-slate-600">{{ $company['website'] }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="xl:col-span-2 flex flex-col gap-5">
        {{-- Small stat boxes --}}
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $totalTransactions }}</p>
                    <p class="text-xs text-slate-500 font-medium">Total Transaksi</p>
                </div>
            </div>

            <a href="{{ route('kas.index') }}" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 flex items-center gap-4 hover:border-indigo-300 hover:shadow-md transition-all duration-200 group">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-200 transition-colors">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $activeKasPeriods }}</p>
                    <p class="text-xs text-slate-500 font-medium">Periode Kas Aktif</p>
                </div>
            </a>
        </div>

        {{-- Recent Transactions Table --}}
        <div class="flex-1 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
                <h3 class="text-sm font-semibold text-slate-800">Transaksi Terbaru</h3>
                <span class="text-xs text-slate-400 font-medium">8 data terakhir</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Deskripsi</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Kategori</th>
                            <th class="text-right px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($recentTransactions as $trx)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <span class="text-xs text-slate-500">{{ $trx->transaction_date->format('d M Y') }}</span>
                                </td>
                                <td class="px-4 py-3 max-w-xs">
                                    <p class="text-sm text-slate-700 truncate font-medium">{{ $trx->description ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                        {{ $trx->type === 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $trx->category->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap text-right">
                                    <span class="text-sm font-semibold {{ $trx->type === 'income' ? 'text-emerald-600' : 'text-red-500' }}">
                                        {{ $trx->type === 'income' ? '+' : '-' }}Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-slate-400 text-sm">
                                    Belum ada transaksi tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
