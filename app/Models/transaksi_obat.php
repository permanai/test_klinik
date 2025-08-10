<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transaksi_obat extends Model
{
    protected $table = 'transaksi_obats';
    protected $fillable = ['pasien_id', 'obat_id', 'tindakan_id', 'qty', 'tagihan', 'status'];
    public function pasien()
    {
        return $this->belongsTo(pasien::class, 'pasien_id', 'id');
    }
    public function obat()
    {
        return $this->belongsTo(obat::class, 'obat_id', 'id');
    }
    public function tindakan()
    {
        return $this->belongsTo(tindakan::class, 'tindakan_id', 'id');
    }
}
