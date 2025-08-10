<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class obat extends Model
{
    protected $table = 'obats';
    protected $fillable = ['nama_obat', 'harga', 'stok', 'status'];
    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'obat_id', 'id');
    }
}
