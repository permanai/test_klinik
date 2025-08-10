<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kecamatan;

class KecamatanSeeder extends Seeder
{
    public function run()
    {
        $kecamatanData = [
            ['KD_KECAMATAN' => '352502', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'BALONGPANGGANG', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352504', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'BENJENG', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352512', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'BUNGAH', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352511', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'CERME', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352515', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'DRIYOREJO', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352505', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'DUDUK SAMPEYAN', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352501', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'DUKUN', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352516', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'GRESIK', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352514', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'KEBOMAS', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352508', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'KEDAMEAN', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352510', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'MANYAR', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352513', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'MENGANTI', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352503', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'PANCENG', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352517', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'SANGKAPURA', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352509', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'SIDAYU', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352518', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'TAMBAK', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352507', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'UJUNG PANGKAH', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
            ['KD_KECAMATAN' => '352506', 'KD_KABUPATEN' => '3525', 'KECAMATAN' => 'WRINGINANOM', 'ninput_oleh' => null, 'ninput_tgl' => null, 'nupdate_oleh' => null, 'nupdate_tgl' => null],
           
        ];

        foreach ($kecamatanData as $data) {
            Kecamatan::create($data);
        }
    }
}
