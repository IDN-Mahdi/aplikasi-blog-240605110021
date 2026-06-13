@extends('admin.layout')
@section('title', 'Kelola Penulis')

@section('content')

@if(session('error'))
<div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-6 text-sm font-medium">
    {{ session('error') }}
</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-200 flex justify-between items-center">
        <h3 class="text-lg font-bold text-slate-800">Daftar Penulis</h3>
        
        @if(session('penulis_id') == 1)
        <button onclick="document.getElementById('modalTambahPenulis').classList.remove('hidden')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-md text-sm font-medium shadow-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> Penulis Baru
        </button>
        @endif
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-semibold">
                    <th class="px-6 py-4">Nama Lengkap</th>
                    <th class="px-6 py-4">Username</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($penulis as $p)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-slate-800 font-bold">
                        {{ $p->nama_depan }} {{ $p->nama_belakang }}
                        @if($p->id == 1) <span class="ml-2 bg-purple-100 text-purple-700 px-2 py-0.5 rounded text-xs uppercase">Admin</span> @endif
                    </td>
                    <td class="px-6 py-4"><span class="inline-block px-2.5 py-1 bg-slate-100 text-blue-600 text-xs font-bold rounded-full">{{ $p->user_name }}</span></td>
                    <td class="px-6 py-4 text-right">
                        
                        @if(session('penulis_id') == 1 || session('penulis_id') == $p->id)
                            <button onclick="bukaModalEditPenulis({{ $p->id }}, '{{ addslashes($p->nama_depan) }}', '{{ addslashes($p->nama_belakang) }}', '{{ addslashes($p->user_name) }}')" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors mr-1">
                                <i class="fas fa-edit"></i>
                            </button>
                            
                            @if($p->id != 1) <form action="{{ route('admin.penulis.destroy', $p->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus penulis ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                            @endif
                        @else
                            <span class="text-xs text-slate-400 italic">No Access</span>
                        @endif

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="modalTambahPenulis" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex justify-between items-center bg-slate-50">
            <h3 class="text-lg font-bold text-slate-800">Tambah Penulis</h3>
            <button onclick="document.getElementById('modalTambahPenulis').classList.add('hidden')" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('admin.penulis.store') }}" method="POST" class="p-6">
            @csrf
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">Nama Depan</label>
                        <input type="text" name="nama_depan" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">Nama Belakang</label>
                        <input type="text" name="nama_belakang" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Username</label>
                    <input type="text" name="user_name" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Password</label>
                    <input type="password" name="password" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500" required>
                </div>
            </div>
            <div class="mt-6 pt-6 border-t border-slate-200 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('modalTambahPenulis').classList.add('hidden')" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-md text-sm hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-sm font-medium">Simpan Penulis</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditPenulis" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex justify-between items-center bg-blue-50">
            <h3 class="text-lg font-bold text-blue-800">Edit Penulis</h3>
            <button onclick="document.getElementById('modalEditPenulis').classList.add('hidden')" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times"></i></button>
        </div>
        <form id="formEditPenulis" method="POST" class="p-6">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">Nama Depan</label>
                        <input type="text" id="edit_nama_depan" name="nama_depan" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">Nama Belakang</label>
                        <input type="text" id="edit_nama_belakang" name="nama_belakang" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Username</label>
                    <input type="text" id="edit_user_name" name="user_name" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Password Baru <span class="font-normal text-slate-400">(Kosongkan jika tidak diganti)</span></label>
                    <input type="password" name="password" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="mt-6 pt-6 border-t border-slate-200 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('modalEditPenulis').classList.add('hidden')" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-md text-sm hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-sm font-medium">Update Penulis</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalEditPenulis(id, depan, belakang, username) {
        document.getElementById('formEditPenulis').action = '/admin/penulis/' + id;
        document.getElementById('edit_nama_depan').value = depan;
        document.getElementById('edit_nama_belakang').value = belakang;
        document.getElementById('edit_user_name').value = username;
        document.getElementById('modalEditPenulis').classList.remove('hidden');
    }
</script>
@endsection