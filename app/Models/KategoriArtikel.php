<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriArtikel extends Model
{
    protected $table = 'kategori_artikel';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function artikel()
    {
        return $this->hasMany(Artikel::class, 'id_kategori');
    }
}