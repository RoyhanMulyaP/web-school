<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        $struktur = [
            'RPL' => [1, 2],
            'AK'  => [1, 2, 3],
            'MP'  => [1, 2, 3, 4],
            'BD'  => [1, 2, 3, 4],
            'LP'  => [1, 2],
        ];

        $tingkat = ['X', 'XI', 'XII'];

        $data = [];

        foreach ($tingkat as $t) {
            foreach ($struktur as $jurusan => $kelasList) {
                foreach ($kelasList as $no) {
                    $data[] = [
                        'id'            => Str::uuid(),
                        'tingkat'       => $t,
                        'jurusan'       => $jurusan,
                        'nomor_kelas'   => $no,
                        'nama_kelas'    => "$t $jurusan $no",
                        'wali_kelas'    => null, // bisa diisi nanti
                        'tahun_ajaran'  => '2025/2026',
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ];
                }
            }
        }

        DB::table('classes')->insert($data);
    }
}
