@extends('admin.layout')
@section('title', 'Kelola Kategori')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-200 flex justify-between items-center">
        <h3 class="text-lg font-bold text-slate-800">Daftar Kategori</h3>
        <button onclick="document.getElementById('modalTambahKategori').classList.remove('hidden')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-md text-sm font-medium shadow-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> Kategori Baru
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-semibold">
                    <th class="px-6 py-4">Nama Kategori</th>
                    <th class="px-6 py-4">Keterangan</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($kategoris as $k)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-slate-800 font-bold">{{ $k->nama_kategori }}</td>
                    <td class="px-6 py-4 text-sm text-slate-500">{{ $k->keterangan }}</td>
                    <td class="px-6 py-4 text-right">
                        <button onclick="bukaModalEditKategori({{ $k->id }}, '{{ addslashes($k->nama_kategori) }}', '{{ addslashes($k->keterangan) }}')" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors mr-1">
                            <i class="fas fa-edit"></i>
                        </button>

                        <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="modalTambahKategori" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex justify-between items-center bg-slate-50">
            <h3 class="text-lg font-bold text-slate-800">Tambah Kategori</h3>
            <button onclick="document.getElementById('modalTambahKategori').classList.add('hidden')" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('admin.kategori.store') }}" method="POST" class="p-6">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500"></textarea>
                </div>
            </div>
            <div class="mt-6 pt-6 border-t border-slate-200 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('modalTambahKategori').classList.add('hidden')" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-md text-sm hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-sm font-medium">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditKategori" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex justify-between items-center bg-blue-50">
            <h3 class="text-lg font-bold text-blue-800">Edit Kategori</h3>
            <button onclick="document.getElementById('modalEditKategori').classList.add('hidden')" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times"></i></button>
        </div>
        <form id="formEditKategori" method="POST" class="p-6">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Nama Kategori</label>
                    <input type="text" id="edit_nama_kategori" name="nama_kategori" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Keterangan</label>
                    <textarea id="edit_keterangan" name="keterangan" rows="3" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
            </div>
            <div class="mt-6 pt-6 border-t border-slate-200 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('modalEditKategori').classList.add('hidden')" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-md text-sm hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-sm font-medium">Update Kategori</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalEditKategori(id, nama, keterangan) {
        document.getElementById('formEditKategori').action = '/admin/kategori/' + id;
        document.getElementById('edit_nama_kategori').value = nama;
        document.getElementById('edit_keterangan').value = keterangan;
        document.getElementById('modalEditKategori').classList.remove('hidden');
    }
</script>
@endsection