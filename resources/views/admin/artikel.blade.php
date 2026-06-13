@extends('admin.layout')
@section('title', 'Kelola Artikel')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-200 flex justify-between items-center">
        <h3 class="text-lg font-bold text-slate-800">Daftar Artikel</h3>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-md text-sm font-medium shadow-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> Artikel Baru
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-semibold">
                    <th class="px-6 py-4">Gambar</th>
                    <th class="px-6 py-4">Judul</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($artikels as $item)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <img src="{{ asset('uploads_artikel/' . $item->gambar) }}" class="w-16 h-10 object-cover rounded shadow-sm" onerror="this.src='https://via.placeholder.com/64x40?text=No+Img'">
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-800 font-medium">{{ $item->judul }}</td>
                    <td class="px-6 py-4"><span class="inline-block px-2.5 py-1 bg-slate-100 text-slate-600 text-xs font-medium rounded-full">{{ $item->kategori->nama_kategori ?? 'Umum' }}</span></td>
                    <td class="px-6 py-4 text-sm text-slate-500">{{ explode(' |', $item->hari_tanggal)[0] }}</td>
                    <td class="px-6 py-4 text-right">
                        <button onclick="bukaModalEdit({{ $item->id }}, '{{ addslashes($item->judul) }}', '{{ $item->id_kategori }}', '{{ addslashes(str_replace(["\r", "\n"], ["", "\\n"], $item->isi)) }}')" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors mr-1">
                            <i class="fas fa-edit"></i>
                        </button>
                        
                        <form action="{{ route('admin.artikel.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');">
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

<div id="modalTambah" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-3xl overflow-hidden max-h-[90vh] flex flex-col">
        <div class="p-6 border-b border-slate-200 flex justify-between items-center bg-slate-50">
            <h3 class="text-lg font-bold text-slate-800">Tambah Artikel & Upload Gambar</h3>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('admin.artikel.store') }}" method="POST" class="p-6 overflow-y-auto">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Judul Artikel</label>
                    <input type="text" name="judul" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Kategori</label>
                    <select name="id_kategori" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 bg-white" required>
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="bg-slate-50 p-4 border border-slate-200 rounded-lg">
                    <label class="block text-xs font-bold text-slate-700 mb-2">Upload & Potong Gambar (Rasio 16:9)</label>
                    <input type="file" id="inputGambarAdd" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 mb-3" accept="image/*">
                    
                    <div id="wadahCropAdd" class="w-full max-h-[300px] overflow-hidden hidden bg-slate-200 rounded">
                        <img id="gambarPreviewAdd" class="max-w-full">
                    </div>
                    <input type="hidden" name="gambar_base64" id="hasilBase64Add">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Isi Artikel</label>
                    <textarea name="isi" rows="6" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500" required></textarea>
                </div>
            </div>
            <div class="mt-6 pt-6 border-t border-slate-200 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-md text-sm font-medium hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-sm font-medium">Simpan Publikasi</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEdit" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-3xl overflow-hidden max-h-[90vh] flex flex-col">
        <div class="p-6 border-b border-slate-200 flex justify-between items-center bg-blue-50">
            <h3 class="text-lg font-bold text-blue-800">Edit Artikel</h3>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times"></i></button>
        </div>
        <form id="formEditArtikel" method="POST" class="p-6 overflow-y-auto">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Judul Artikel</label>
                    <input type="text" name="judul" id="edit_judul" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Kategori</label>
                    <select name="id_kategori" id="edit_kategori" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 bg-white" required>
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="bg-slate-50 p-4 border border-slate-200 rounded-lg">
                    <label class="block text-xs font-bold text-slate-700 mb-2">Ganti Gambar (Opsional)</label>
                    <input type="file" id="inputGambarEdit" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 mb-3" accept="image/*">
                    
                    <div id="wadahCropEdit" class="w-full max-h-[300px] overflow-hidden hidden bg-slate-200 rounded">
                        <img id="gambarPreviewEdit" class="max-w-full">
                    </div>
                    <input type="hidden" name="gambar_base64" id="hasilBase64Edit">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Isi Artikel</label>
                    <textarea name="isi" id="edit_isi" rows="6" class="w-full border border-slate-200 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" required></textarea>
                </div>
            </div>
            <div class="mt-6 pt-6 border-t border-slate-200 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-md text-sm font-medium hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-sm font-medium">Update Artikel</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalEdit(id, judul, id_kategori, isi) {
        document.getElementById('formEditArtikel').action = '/admin/artikel/' + id;
        document.getElementById('edit_judul').value = judul;
        document.getElementById('edit_kategori').value = id_kategori;
        document.getElementById('edit_isi').value = isi;
        document.getElementById('modalEdit').classList.remove('hidden');
    }

    // Inisialisasi Cropper Form Tambah
    let cropperAdd;
    document.getElementById('inputGambarAdd').addEventListener('change', function (e) {
        let files = e.target.files;
        if (files && files.length > 0) {
            let url = URL.createObjectURL(files[0]);
            let image = document.getElementById('gambarPreviewAdd');
            image.src = url;
            document.getElementById('wadahCropAdd').classList.remove('hidden');

            if (cropperAdd) { cropperAdd.destroy(); }
            cropperAdd = new Cropper(image, {
                aspectRatio: 16 / 9,
                viewMode: 1,
                crop: function () {
                    document.getElementById('hasilBase64Add').value = cropperAdd.getCroppedCanvas().toDataURL('image/jpeg');
                }
            });
        }
    });

    // Inisialisasi Cropper Form Edit
    let cropperEdit;
    document.getElementById('inputGambarEdit').addEventListener('change', function (e) {
        let files = e.target.files;
        if (files && files.length > 0) {
            let url = URL.createObjectURL(files[0]);
            let image = document.getElementById('gambarPreviewEdit');
            image.src = url;
            document.getElementById('wadahCropEdit').classList.remove('hidden');

            if (cropperEdit) { cropperEdit.destroy(); }
            cropperEdit = new Cropper(image, {
                aspectRatio: 16 / 9,
                viewMode: 1,
                crop: function () {
                    document.getElementById('hasilBase64Edit').value = cropperEdit.getCroppedCanvas().toDataURL('image/jpeg');
                }
            });
        }
    });
</script>
@endsection