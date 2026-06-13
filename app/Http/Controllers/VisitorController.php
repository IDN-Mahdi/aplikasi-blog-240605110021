<?php
namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\KategoriArtikel;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function index(Request $request)
    {
        $kategori_aktif = $request->query('kategori');
        $kategoris = KategoriArtikel::withCount('artikel')->get();

        $query = Artikel::with(['penulis', 'kategori'])->orderBy('id', 'desc');

        if ($kategori_aktif) {
            $query->where('id_kategori', $kategori_aktif);
        }

        $artikels = $query->limit(5)->get();

        return view('frontend.home', compact('artikels', 'kategoris', 'kategori_aktif'));
    }

    public function detail($id)
    {
        $artikel = Artikel::with(['penulis', 'kategori'])->findOrFail($id);
        $kategoris = KategoriArtikel::withCount('artikel')->get();
        $artikel_terkait = Artikel::where('id_kategori', $artikel->id_kategori)
                                  ->where('id', '!=', $id)
                                  ->orderBy('id', 'desc')
                                  ->limit(5)->get();

        return view('frontend.detail', compact('artikel', 'kategoris', 'artikel_terkait'));
    }
}