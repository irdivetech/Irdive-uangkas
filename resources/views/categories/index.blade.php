@extends('layouts.dashboard')

@section('title', 'Manajemen Kategori')
@section('page-title', 'Kategori Transaksi')
@section('page-subtitle', 'Kelola kategori untuk pemasukan dan pengeluaran kas')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Kategori Master</h2>
        <p class="text-sm text-slate-500 mt-0.5">Semua data kategori untuk form transaksi.</p>
    </div>
    <button onclick="openCatModal()"
            class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-sm transition-all duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Kategori
    </button>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    @if($categories->isEmpty())
        <div class="py-16 text-center">
            <p class="text-slate-500 font-semibold mb-2">Belum ada Kategori</p>
            <button onclick="openCatModal()" class="text-indigo-600 font-medium text-sm">Buat kategori pertama Anda +</button>
        </div>
    @else
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase">Nama Kategori</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase">Tipe</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($categories as $cat)
                <tr class="hover:bg-slate-50/50">
                    <td class="px-6 py-4 font-semibold text-slate-700">{{ $cat->name }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $cat->type === 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $cat->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form method="POST" action="{{ route('categories.destroy', $cat->id) }}" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

{{-- Modal Tambah --}}
<div id="catModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeCatModal()"></div>
    <div class="relative w-full max-w-sm bg-white rounded-2xl shadow-2xl overflow-hidden z-10">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            <div class="saldo-gradient px-6 py-4 text-white">
                <h3 class="font-bold">Tambah Kategori</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-semibold mb-1 cursor-pointer">Nama Kategori</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1 cursor-pointer">Tipe Kategori</label>
                    <select name="type" required class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500">
                        <option value="income">Pemasukan (Income)</option>
                        <option value="expense">Pengeluaran (Expense)</option>
                    </select>
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 flex justify-end gap-3 rounded-b-2xl">
                <button type="button" onclick="closeCatModal()" class="px-4 py-2 text-sm bg-white border rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 text-sm text-white bg-indigo-600 rounded-xl">Simpan</button>
            </div>
        </form>
    </div>
</div>
<script>
    function openCatModal() { document.getElementById('catModal').classList.replace('hidden', 'flex'); }
    function closeCatModal() { document.getElementById('catModal').classList.replace('flex', 'hidden'); }
</script>
@endsection
