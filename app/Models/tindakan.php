<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tindakan extends Model
{
    protected $table = 'tindakans';
    protected $fillable = ['nama_tindakan', 'harga'];
    public function transaksi_obat()
    {
        return $this->hasMany(transaksi_obat::class, 'tindakan_id', 'id');
    }
    public function pendaftaran()
    {
        return $this->hasMany(pendaftaran::class, 'tindakan_id', 'id');
    }
}
