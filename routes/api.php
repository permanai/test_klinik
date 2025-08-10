<?php

use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/kelurahan-gresik', function() {
    return Kecamatan::whereHas('kecamatan', function($query) {
        $query->where('kabupaten', 'Gresik');
    })->get();
});
