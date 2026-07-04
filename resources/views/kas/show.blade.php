@extends('layouts.dashboard')

@section('title', 'Detail Periode: ' . $period->name)
@section('page-title', 'Detail Periode Kas')
@section('page-subtitle', 'Kelola pembayaran dan cicilan anggota untuk periode ini')

@section('content')

{{-- ── Header & Summary ──────────────────────────────────────────────────────── --}}
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('kas.index') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 hover:text-indigo-600 hover:border-indigo-300 hover:bg-indigo-50 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <div class="flex items-center gap-3">
                <h2 class="text-2xl font-bold text-slate-800">{{ $period->name }}</h2>
                @if($period->is_active)
                    <span class="bg-emerald-100 text-emerald-700 text-xs font-bold px-2.5 py-1 rounded-full">Aktif</span>
                @else
                    <span class="bg-slate-100 text-slate-600 text-xs font-bold px-2.5 py-1 rounded-full">Selesai</span>
                @endif
            </div>
            <p class="text-sm text-slate-500 mt-1">
                {{ \Carbon\Carbon::parse($period->start_date)->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($period->end_date)->translatedFormat('d M Y') }}
            </p>
        </div>
    </div>
    <div class="flex gap-3">
        <div class="bg-white px-5 py-3 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Target Per Anggota</p>
            <p class="text-xl font-bold text-indigo-700">Rp {{ number_format($period->amount_due, 0, ',', '.') }}</p>
        </div>
        <div class="bg-emerald-500 px-5 py-3 rounded-2xl shadow-lg shadow-emerald-500/20 text-white">
            <p class="text-xs font-semibold text-emerald-100 uppercase tracking-wider mb-1">Total Terkumpul</p>
            <p class="text-xl font-bold">Rp {{ number_format($totalCollected, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

{{-- ── Tabel Anggota Berdasarkan Status ──────────────────────────────────────── --}}
@if($isAdmin)
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" x-data="{ tab: 'partial' }">
    
    {{-- Tabs --}}
    <div class="flex overflow-x-auto border-b border-slate-200 bg-slate-50/50">
        <button @click="tab = 'partial'"
                :class="tab === 'partial' ? 'text-indigo-600 border-indigo-600 bg-white' : 'text-slate-500 border-transparent hover:text-slate-700 hover:bg-slate-50'"
                class="flex items-center gap-2 px-6 py-4 font-bold text-sm border-b-2 transition-all whitespace-nowrap">
            <span class="w-5 h-5 rounded-md bg-amber-100 text-amber-600 flex items-center justify-center text-xs">{{ $partialPayments->count() }}</span>
            Mencicil (Partial)
        </button>
        <button @click="tab = 'unpaid'"
                :class="tab === 'unpaid' ? 'text-indigo-600 border-indigo-600 bg-white' : 'text-slate-500 border-transparent hover:text-slate-700 hover:bg-slate-50'"
                class="flex items-center gap-2 px-6 py-4 font-bold text-sm border-b-2 transition-all whitespace-nowrap">
            <span class="w-5 h-5 rounded-md bg-red-100 text-red-600 flex items-center justify-center text-xs">{{ $unpaidMembers->count() }}</span>
            Belum Bayar
        </button>
        <button @click="tab = 'paid'"
                :class="tab === 'paid' ? 'text-indigo-600 border-indigo-600 bg-white' : 'text-slate-500 border-transparent hover:text-slate-700 hover:bg-slate-50'"
                class="flex items-center gap-2 px-6 py-4 font-bold text-sm border-b-2 transition-all whitespace-nowrap">
            <span class="w-5 h-5 rounded-md bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs">{{ $paidPayments->count() }}</span>
            Sudah Lunas
        </button>
    </div>

    {{-- Content: Sedang Mencicil --}}
    <div x-show="tab === 'partial'" class="p-0">
        @if($partialPayments->isEmpty())
            <div class="py-16 text-center text-slate-500 text-sm">Tidak ada anggota yang sedang mencicil.</div>
        @else
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-100">
                    <tr><th class="px-6 py-4">Nama Anggota</th><th class="px-6 py-4">Terkumpul</th><th class="px-6 py-4">Sisa Tagihan</th><th class="px-6 py-4 text-center">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($partialPayments as $payment)
                        @php $sisa = $period->amount_due - $payment->total_paid; @endphp
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-4 font-bold text-slate-700">{{ $payment->user->name }}</td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-indigo-600">Rp {{ number_format($payment->total_paid, 0, ',', '.') }}</span>
                                <div class="w-full bg-slate-100 h-1.5 rounded-full mt-1.5 overflow-hidden">
                                    <div class="bg-amber-400 h-full rounded-full" style="width: {{ ($payment->total_paid / $period->amount_due) * 100 }}%"></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-red-500 font-bold">Rp {{ number_format($sisa, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center">
                                <button onclick="openPayModal({{ $payment->user->id }}, '{{ $payment->user->name }}', {{ $sisa }})"
                                        class="bg-indigo-50 text-indigo-700 hover:bg-indigo-600 hover:text-white px-3 py-1.5 rounded-lg font-bold text-xs transition-all">
                                    Tambah Cicilan
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- Content: Belum Bayar --}}
    <div x-show="tab === 'unpaid'" x-cloak class="p-0">
        @if($unpaidMembers->isEmpty())
            <div class="py-16 text-center text-slate-500 text-sm">Semua anggota sudah mulai membayar! 🎉</div>
        @else
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-100">
                    <tr><th class="px-6 py-4">Nama Anggota</th><th class="px-6 py-4">Status</th><th class="px-6 py-4 text-center">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($unpaidMembers as $user)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-4 font-bold text-slate-700">{{ $user->name }}</td>
                            <td class="px-6 py-4"><span class="bg-red-100 text-red-600 px-2.5 py-1 text-xs font-bold rounded-lg">Rp 0 (Belum ada)</span></td>
                            <td class="px-6 py-4 text-center">
                                <button onclick="openPayModal({{ $user->id }}, '{{ $user->name }}', {{ $period->amount_due }})"
                                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-bold text-xs shadow-sm transition-all">
                                    Mulai Bayar / Cicil
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- Content: Sudah Lunas --}}
    <div x-show="tab === 'paid'" x-cloak class="p-0">
        @if($paidPayments->isEmpty())
            <div class="py-16 text-center text-slate-500 text-sm">Belum ada anggota yang lunas sepenuhnya.</div>
        @else
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-100">
                    <tr><th class="px-6 py-4">Nama Anggota</th><th class="px-6 py-4">Total Bayar</th><th class="px-6 py-4 text-right">Terakhir Cicil (Lunas)</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($paidPayments as $payment)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-4 font-bold text-slate-700">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $payment->user->name }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-emerald-600 font-bold">Rp {{ number_format($payment->total_paid, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right text-slate-400 text-xs">{{ $payment->last_paid_at ? $payment->last_paid_at->format('d M Y, H:i') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@else
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-8 text-center max-w-xl mx-auto">
    <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    </div>
    <h3 class="font-bold text-2xl text-slate-800 mb-2">Status Kas Anda</h3>
    <p class="text-slate-500 text-sm mb-6">Periode: {{ $period->name }}</p>

    @if($myPayment->status === 'paid')
        <div class="inline-flex items-center gap-2 bg-emerald-100 text-emerald-700 px-5 py-3 rounded-xl font-bold mb-4 w-full justify-center text-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Lunas
        </div>
        <p class="text-emerald-700 font-bold">Total Dibayar: Rp {{ number_format($myPayment->total_paid, 0, ',', '.') }}</p>
    @else
        @php $sisa = $period->amount_due - $myPayment->total_paid; @endphp
        
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                <p class="text-xs text-slate-400 font-bold uppercase mb-1">Sudah Dibayar</p>
                <p class="font-bold text-lg text-slate-800">Rp {{ number_format($myPayment->total_paid, 0, ',', '.') }}</p>
            </div>
            <div class="bg-red-50 rounded-xl p-4 border border-red-100">
                <p class="text-xs text-red-400 font-bold uppercase mb-1">Kekurangan</p>
                <p class="font-bold text-lg text-red-600">Rp {{ number_format($sisa, 0, ',', '.') }}</p>
            </div>
        </div>

        <button onclick="openPayModal({{ $currentUser->id }}, '{{ $currentUser->name }} (Anda)', {{ $sisa }})" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-md hover:shadow-indigo-500/20 w-full flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            Lakukan Pembayaran
        </button>
    @endif
</div>
@endif

{{-- ── Modal Form Pembayaran / Cicilan ─────────────────────────────────────── --}}
<div id="payModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closePayModal()"></div>
    <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden z-10">
        <form method="POST" action="{{ route('kas.store') }}">
            @csrf
            <input type="hidden" name="period_id" value="{{ $period->id }}">
            <input type="hidden" name="user_id" id="modal-user-id">
            
            <div class="saldo-gradient px-6 py-5 text-white">
                <h3 class="font-bold text-lg">Catat Pembayaran Kas</h3>
                <p class="text-indigo-200 text-xs mt-1">Pembayaran untuk: <span id="modal-user-name" class="font-bold text-white"></span></p>
            </div>
            
            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700">Tanggal Bayar</label>
                    <input type="date" name="transaction_date" value="{{ now()->format('Y-m-d') }}" required class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700">Jumlah Dibayar (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 font-bold text-slate-400">Rp</span>
                        <input type="number" name="amount" id="modal-amount" required min="1" step="1"
                               class="w-full pl-10 pr-3.5 py-2.5 text-lg font-bold text-indigo-700 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Sisa tagihan untuk lunas: <strong class="text-red-500" id="modal-sisa"></strong></p>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1 text-slate-700">Keterangan (Opsional)</label>
                    <input type="text" name="description" placeholder="Catatan cicilan..." class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            
            <div class="px-6 py-4 bg-slate-50 flex justify-end gap-3 rounded-b-2xl border-t border-slate-200">
                <button type="button" onclick="closePayModal()" class="px-5 py-2.5 text-sm font-semibold text-slate-600 bg-white border border-slate-300 rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-sm">Simpan Cicilan</button>
            </div>
        </form>
    </div>
</div>

{{-- Include Alpine.js for Tabs --}}
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
    function openPayModal(userId, userName, suggestedAmount) {
        document.getElementById('modal-user-id').value = userId;
        document.getElementById('modal-user-name').innerText = userName;
        document.getElementById('modal-amount').value = suggestedAmount;
        document.getElementById('modal-sisa').innerText = "Rp " + suggestedAmount.toLocaleString('id-ID');
        document.getElementById('payModal').classList.replace('hidden', 'flex');
    }
    function closePayModal() { document.getElementById('payModal').classList.replace('flex', 'hidden'); }
</script>
@endsection
