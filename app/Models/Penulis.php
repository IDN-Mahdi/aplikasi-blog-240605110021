<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Penulis extends Authenticatable
{
    protected $table = 'penulis';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function getAuthPassword()
    {
        return $this->password;
    }

    public function artikel()
    {
        return $this->hasMany(Artikel::class, 'id_penulis');
    }
}