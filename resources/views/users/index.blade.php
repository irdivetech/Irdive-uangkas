@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Anggota & Tim')
@section('page-subtitle', 'Manajemen akun login dan pencatatan anggota kas perusahaan')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Daftar Pengguna</h2>
        <p class="text-sm text-slate-500 mt-0.5">Tambah dan kelola hak akses tim Anda.</p>
    </div>
    <button onclick="openUserModal()"
            class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-sm transition-all duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Anggota
    </button>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    @if($users->isEmpty())
        <div class="py-16 text-center">
            <p class="text-slate-500 font-semibold mb-2">Belum ada Pengguna</p>
            <button onclick="openUserModal()" class="text-indigo-600 font-medium text-sm">Tambahkan anggota pertama Anda +</button>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase">Nama Anggota</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase">Username</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase">Email</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase">Peran (Role)</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase">Status</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($users as $user)
                    <tr class="hover:bg-slate-50/50">
                        <td class="px-6 py-4">
                            <p class="font-bold text-slate-700">{{ $user->name }}</p>
                        </td>
                        <td class="px-6 py-4 text-slate-600 font-medium">
                            {{ $user->username ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ $user->email ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $user->role === 'admin' ? 'bg-indigo-100 text-indigo-700' : ($user->role === 'bendahara' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($user->is_active)
                                <span class="bg-emerald-100 text-emerald-600 px-2 py-0.5 rounded-full text-xs font-bold">Aktif</span>
                            @else
                                <span class="bg-red-100 text-red-600 px-2 py-0.5 rounded-full text-xs font-bold">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <button onclick="openEditModal({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ addslashes($user->username) }}', '{{ addslashes($user->email) }}', '{{ $user->role }}')" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold">Edit</button>
                                <form method="POST" action="{{ route('users.destroy', $user->id) }}" onsubmit="return confirm('Hapus/Nonaktifkan anggota ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:text-red-800 font-semibold">Nonaktifkan/Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Modal Tambah --}}
<div id="userModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeUserModal()"></div>
    <div class="relative w-full max-w-sm bg-white rounded-2xl shadow-2xl overflow-hidden z-10">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="saldo-gradient px-6 py-4 text-white">
                <h3 class="font-bold">Tambah Anggota</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500" placeholder="Misal: Budi Santoso">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Username <span class="text-xs text-slate-400 font-normal">(Untuk Login)</span></label>
                    <input type="text" name="username" required class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500" placeholder="Misal: budi_s">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Email</label>
                    <input type="email" name="email" required class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500" placeholder="Misal: budi@irdive.tech">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Password</label>
                    <input type="password" name="password" required minlength="6" class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500" placeholder="Minimal 6 karakter">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Role / Peran</label>
                    <select name="role" required class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500">
                        <option value="anggota">Anggota</option>
                        <option value="bendahara">Bendahara</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 flex justify-end gap-3 rounded-b-2xl">
                <button type="button" onclick="closeUserModal()" class="px-4 py-2 text-sm bg-white border rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 text-sm text-white bg-indigo-600 rounded-xl">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="editUserModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeEditModal()"></div>
    <div class="relative w-full max-w-sm bg-white rounded-2xl shadow-2xl overflow-hidden z-10">
        <form method="POST" action="" id="editUserForm">
            @csrf @method('PUT')
            <div class="saldo-gradient px-6 py-4 text-white">
                <h3 class="font-bold">Edit Anggota</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="edit-name" required class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Username <span class="text-xs text-slate-400 font-normal">(Untuk Login)</span></label>
                    <input type="text" name="username" id="edit-username" required class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Email <span class="text-xs text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="email" name="email" id="edit-email" class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Password Baru <span class="text-xs text-slate-400 font-normal">(Kosongkan jika tak diubah)</span></label>
                    <input type="password" name="password" minlength="6" class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500" placeholder="Minimal 6 karakter">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Role / Peran</label>
                    <select name="role" id="edit-role" required class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500">
                        <option value="anggota">Anggota</option>
                        <option value="bendahara">Bendahara</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 flex justify-end gap-3 rounded-b-2xl border-t border-slate-200">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-sm bg-white border rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 text-sm text-white bg-indigo-600 rounded-xl">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openUserModal() { document.getElementById('userModal').classList.replace('hidden', 'flex'); }
    function closeUserModal() { document.getElementById('userModal').classList.replace('flex', 'hidden'); }

    function openEditModal(id, name, username, email, role) {
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-username').value = username;
        document.getElementById('edit-email').value = email;
        document.getElementById('edit-role').value = role;
        document.getElementById('editUserForm').action = "/users/" + id;
        document.getElementById('editUserModal').classList.replace('hidden', 'flex');
    }
    function closeEditModal() { document.getElementById('editUserModal').classList.replace('flex', 'hidden'); }
</script>
@endsection
