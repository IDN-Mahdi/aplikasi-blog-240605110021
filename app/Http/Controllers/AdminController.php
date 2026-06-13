<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\KategoriArtikel;
use App\Models\Penulis;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalArtikel = Artikel::count();
        $totalKategori = KategoriArtikel::count();
        $totalPenulis = Penulis::count();
        return view('admin.dashboard', compact('totalArtikel', 'totalKategori', 'totalPenulis'));
    }

    // --- ARTIKEL CRUD ---
    public function indexArtikel()
    {
        // GANTI kata latest() menjadi orderBy('id', 'desc')
        $artikels = Artikel::with(['penulis', 'kategori'])->orderBy('id', 'desc')->get();
        $kategoris = KategoriArtikel::all();
        
        return view('admin.artikel', compact('artikels', 'kategoris'));
    }

    // Fungsi bantuan untuk mengubah gambar crop (Base64) menjadi file asli
    private function uploadBase64Image($base64Data)
    {
        $imgData = substr($base64Data, strpos($base64Data, ',') + 1);
        $imgData = base64_decode($imgData);
        $fileName = time() . '_' . uniqid() . '.jpg';
        
        // Buat folder otomatis jika belum ada
        $path = public_path('uploads_artikel');
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }
        
        file_put_contents($path . '/' . $fileName, $imgData);
        return $fileName;
    }

    public function storeArtikel(Request $request)
    {
        // Sesuaikan dengan struktur kolom di database Anda
        Artikel::create([
            'judul' => $request->judul,
            'id_kategori' => $request->id_kategori,
            'id_penulis' => 1, // Default sementara, gunakan session/auth ID jika sudah ada login
            'isi' => $request->isi,
            'hari_tanggal' => now()->format('d F Y | H:i T'),
            'gambar' => 'default.jpg' // Handle upload gambar di sini jika diperlukan
        ]);
        return back()->with('success', 'Artikel berhasil ditambahkan!');
    }

    // --- TAMBAHAN UNTUK EDIT ARTIKEL ---
    public function updateArtikel(Request $request, $id)
    {
        $artikel = Artikel::findOrFail($id);
        
        $dataUpdate = [
            'judul' => $request->judul,
            'id_kategori' => $request->id_kategori,
            'isi' => $request->isi,
        ];

        // Jika admin mengupload gambar baru
        if ($request->gambar_base64) {
            $dataUpdate['gambar'] = $this->uploadBase64Image($request->gambar_base64);
        }

        $artikel->update($dataUpdate);
        return back()->with('success', 'Artikel berhasil diperbarui!');
    }

    public function destroyArtikel($id)
    {
        Artikel::findOrFail($id)->delete();
        return back()->with('success', 'Artikel berhasil dihapus!');
    }

    // --- KATEGORI CRUD ---
    public function indexKategori()
    {
        $kategoris = KategoriArtikel::all();
        return view('admin.kategori', compact('kategoris'));
    }

    public function storeKategori(Request $request)
    {
        KategoriArtikel::create([
            'nama_kategori' => $request->nama_kategori,
            'keterangan' => $request->keterangan
        ]);
        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function destroyKategori($id)
    {
        KategoriArtikel::findOrFail($id)->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }

    // --- PENULIS CRUD ---
    public function indexPenulis()
    {
        $penulis = Penulis::all();
        return view('admin.penulis', compact('penulis'));
    }

    public function storePenulis(Request $request)
    {
        Penulis::create([
            'nama_depan' => $request->nama_depan,
            'nama_belakang' => $request->nama_belakang,
            'user_name' => $request->user_name,
            'password' => $request->password, // Seharusnya di-hash bcrypt()
            'foto' => 'default.png'
        ]);
        return back()->with('success', 'Penulis berhasil ditambahkan!');
    }

    public function destroyPenulis($id)
    {
        Penulis::findOrFail($id)->delete();
        return back()->with('success', 'Penulis berhasil dihapus!');
    }

    // --- TAMBAHAN UPDATE KATEGORI ---
    public function updateKategori(Request $request, $id)
    {
        $kategori = KategoriArtikel::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'keterangan' => $request->keterangan
        ]);
        return back()->with('success', 'Kategori berhasil diperbarui!');
    }

    // --- TAMBAHAN UPDATE PENULIS ---
    public function updatePenulis(Request $request, $id)
    {
        // Fitur Khusus: Hanya admin (ID 1) atau pemilik akun yang bisa edit
        if (session('penulis_id') != 1 && session('penulis_id') != $id) {
            return back()->with('error', 'Akses ditolak! Anda bukan Admin.');
        }

        $penulis = Penulis::findOrFail($id);
        $dataUpdate = [
            'nama_depan' => $request->nama_depan,
            'nama_belakang' => $request->nama_belakang,
            'user_name' => $request->user_name,
        ];
        
        // Update password hanya jika kolom password diisi
        if ($request->filled('password')) {
            $dataUpdate['password'] = $request->password;
        }

        $penulis->update($dataUpdate);
        return back()->with('success', 'Data Penulis berhasil diperbarui!');
    }
}