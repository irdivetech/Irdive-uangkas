@extends('layouts.dashboard')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')
@section('page-subtitle', 'Semua catatan pemasukan & pengeluaran kas perusahaan')

@section('content')

{{-- ── Summary Cards ─────────────────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">

    {{-- Net Balance --}}
    <div class="relative overflow-hidden rounded-2xl saldo-gradient text-white p-5 shadow-xl shadow-indigo-900/20">
        <div class="absolute -top-4 -right-4 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
        <div class="relative z-10">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-sm font-medium text-indigo-200">Saldo Bersih (Filter)</span>
            </div>
            <p class="text-3xl font-bold">Rp {{ number_format($netBalance, 0, ',', '.') }}</p>
            <p class="text-indigo-200 text-xs mt-1">Pemasukan – Pengeluaran</p>
        </div>
    </div>

    {{-- Total Income --}}
    <div class="relative overflow-hidden rounded-2xl income-gradient text-white p-5 shadow-lg shadow-emerald-900/20">
        <div class="absolute -top-4 -right-4 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
        <div class="relative z-10">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                    </svg>
                </div>
                <span class="text-sm font-medium text-emerald-200">Total Pemasukan</span>
            </div>
            <p class="text-3xl font-bold">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
            <p class="text-emerald-200 text-xs mt-1">Semua income sesuai filter</p>
        </div>
    </div>

    {{-- Total Expense --}}
    <div class="relative overflow-hidden rounded-2xl expense-gradient text-white p-5 shadow-lg shadow-red-900/20">
        <div class="absolute -top-4 -right-4 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
        <div class="relative z-10">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                    </svg>
                </div>
                <span class="text-sm font-medium text-red-200">Total Pengeluaran</span>
            </div>
            <p class="text-3xl font-bold">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
            <p class="text-red-200 text-xs mt-1">Semua expense sesuai filter</p>
        </div>
    </div>
</div>

{{-- ── Filter Bar ────────────────────────────────────────────────────────────── --}}
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 mb-5">
    <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-wrap gap-3 items-end">

        {{-- Search --}}
        <div class="flex-1 min-w-44">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Cari Deskripsi</label>
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Ketik deskripsi..."
                       class="w-full pl-9 pr-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition-all">
            </div>
        </div>

        {{-- Type --}}
        <div class="min-w-36">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tipe</label>
            <select name="type"
                    class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition-all">
                <option value="">Semua Tipe</option>
                <option value="income"  {{ request('type') === 'income'  ? 'selected' : '' }}>Pemasukan</option>
                <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
        </div>

        {{-- Category --}}
        <div class="min-w-44">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kategori</label>
            <select name="category_id"
                    class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition-all">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }} ({{ $cat->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Date From --}}
        <div class="min-w-36">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition-all">
        </div>

        {{-- Date To --}}
        <div class="min-w-36">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition-all">
        </div>

        {{-- Buttons --}}
        <div class="flex gap-2">
            <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm shadow-indigo-200 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                </svg>
                Filter
            </button>
            @if(request()->hasAny(['search','type','category_id','date_from','date_to']))
                <a href="{{ route('transactions.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-300 hover:border-slate-400 text-slate-600 text-sm font-semibold rounded-xl transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- ── Transactions Table ────────────────────────────────────────────────────── --}}
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

    {{-- Table Header --}}
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50/50">
        <div class="flex items-center gap-3">
            <h3 class="text-sm font-bold text-slate-700">Daftar Transaksi</h3>
            <span class="bg-indigo-100 text-indigo-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                {{ $transactions->total() }} record
            </span>
        </div>
        <div class="flex items-center gap-3">
            <p class="text-xs text-slate-400 hidden sm:block">
                Halaman {{ $transactions->currentPage() }} dari {{ $transactions->lastPage() }}
            </p>
        </div>
    </div>

    @if($transactions->isEmpty())
        <div class="py-20 text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-slate-100 rounded-2xl flex items-center justify-center">
                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <p class="text-slate-500 font-semibold">Belum ada transaksi</p>
            <p class="text-slate-400 text-sm mt-1 mb-4">Mulai catat transaksi pertama Anda.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">#</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Tanggal</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Deskripsi</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Kategori</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Dicatat Oleh</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tipe</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($transactions as $idx => $trx)
                        <tr class="hover:bg-slate-50/70 transition-colors group">

                            {{-- No --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs font-medium text-slate-400">
                                    {{ ($transactions->currentPage() - 1) * $transactions->perPage() + $idx + 1 }}
                                </span>
                            </td>

                            {{-- Tanggal --}}
                            <td class="px-4 py-4 whitespace-nowrap">
                                <p class="text-sm font-semibold text-slate-700">{{ $trx->transaction_date->format('d M Y') }}</p>
                                <p class="text-xs text-slate-400">{{ $trx->created_at->format('H:i') }} WIB</p>
                            </td>

                            {{-- Deskripsi --}}
                            <td class="px-4 py-4 max-w-xs">
                                <p class="text-sm text-slate-700 font-medium truncate" title="{{ $trx->description }}">
                                    {{ $trx->description ?: '—' }}
                                </p>
                                @if($trx->receipt_image)
                                    <span class="text-xs text-indigo-500 flex items-center gap-1 mt-0.5">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                        </svg>
                                        Lampiran tersedia
                                    </span>
                                @endif
                            </td>

                            {{-- Kategori --}}
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold
                                    {{ $trx->type === 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-600' }}">
                                    {{ $trx->category->name ?? '—' }}
                                </span>
                            </td>

                            {{-- Dicatat Oleh --}}
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($trx->creator->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <span class="text-sm text-slate-600 whitespace-nowrap">{{ $trx->creator->name ?? '—' }}</span>
                                </div>
                            </td>

                            {{-- Tipe --}}
                            <td class="px-4 py-4 text-center whitespace-nowrap">
                                @if($trx->type === 'income')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                                        </svg>
                                        Pemasukan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-600">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                                        </svg>
                                        Pengeluaran
                                    </span>
                                @endif
                            </td>

                            {{-- Jumlah --}}
                            <td class="px-4 py-4 text-right whitespace-nowrap">
                                <span class="text-base font-bold {{ $trx->type === 'income' ? 'text-emerald-600' : 'text-red-500' }}">
                                    {{ $trx->type === 'income' ? '+' : '-' }}Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </span>
                            </td>

                        </tr>
                    @endforeach
                </tbody>

                {{-- Page subtotal --}}
                <tfoot class="border-t-2 border-slate-200 bg-slate-50">
                    <tr>
                        <td colspan="5" class="px-6 py-3.5 text-sm font-semibold text-slate-600">
                            Subtotal Halaman Ini
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="text-xs text-slate-400">{{ $transactions->count() }} baris</span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            @php
                                $pageIncome  = $transactions->where('type','income')->sum('amount');
                                $pageExpense = $transactions->where('type','expense')->sum('amount');
                                $pageNet     = $pageIncome - $pageExpense;
                            @endphp
                            <span class="text-sm font-bold {{ $pageNet >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                                {{ $pageNet >= 0 ? '+' : '' }}Rp {{ number_format($pageNet, 0, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Pagination --}}
        @if($transactions->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
                <p class="text-sm text-slate-500">
                    Menampilkan
                    <span class="font-semibold text-slate-700">{{ $transactions->firstItem() }}–{{ $transactions->lastItem() }}</span>
                    dari
                    <span class="font-semibold text-slate-700">{{ $transactions->total() }}</span>
                    transaksi
                </p>
                <div class="flex items-center gap-1">
                    @if($transactions->onFirstPage())
                        <span class="px-3 py-1.5 text-sm text-slate-300 bg-slate-50 border border-slate-200 rounded-lg cursor-not-allowed">‹</span>
                    @else
                        <a href="{{ $transactions->previousPageUrl() }}"
                           class="px-3 py-1.5 text-sm text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-indigo-50 hover:border-indigo-300 hover:text-indigo-600 transition-all">‹</a>
                    @endif

                    @foreach($transactions->getUrlRange(max(1, $transactions->currentPage()-2), min($transactions->lastPage(), $transactions->currentPage()+2)) as $page => $url)
                        @if($page == $transactions->currentPage())
                            <span class="px-3 py-1.5 text-sm font-bold text-white bg-indigo-600 border border-indigo-600 rounded-lg">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}"
                               class="px-3 py-1.5 text-sm text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-indigo-50 hover:border-indigo-300 hover:text-indigo-600 transition-all">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($transactions->hasMorePages())
                        <a href="{{ $transactions->nextPageUrl() }}"
                           class="px-3 py-1.5 text-sm text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-indigo-50 hover:border-indigo-300 hover:text-indigo-600 transition-all">›</a>
                    @else
                        <span class="px-3 py-1.5 text-sm text-slate-300 bg-slate-50 border border-slate-200 rounded-lg cursor-not-allowed">›</span>
                    @endif
                </div>
            </div>
        @endif
    @endif
</div>


@endsection
