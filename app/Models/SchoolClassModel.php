<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SchoolClassModel extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'id',
        'tingkat',
        'jurusan',
        'nomor_kelas',
        'nama_kelas',
        'wali_kelas',
        'tahun_ajaran',
        'kapasitas',
        'ruangan',
        'deskripsi',
        'status'
    ];

    protected $casts = [
        'id' => 'string',
        'nomor_kelas' => 'integer',
        'kapasitas' => 'integer',
    ];

    protected $keyType = 'string';

    public $incrementing = false;

    // Static method untuk generate nama kelas
    public static function generateNamaKelas($tingkat, $jurusan, $nomor_kelas)
    {
        return "$tingkat $jurusan $nomor_kelas";
    }

    // Static method untuk daftar jurusan
    public static function listJurusan()
    {
        return [
            'RPL' => 'Rekayasa Perangkat Lunak',
            'AK' => 'Akuntansi',
            'BD' => 'Bisnis Digital',
            'LP' => 'Layanan Perbankan',
            'MP' => 'Manajemen Perkantoran',
        ];
    }

    // Static method untuk daftar tingkat
    public static function listTingkat()
    {
        return [
            'X' => 'Kelas 10 (X)',
            'XI' => 'Kelas 11 (XI)',
            'XII' => 'Kelas 12 (XII)',
            'XIII' => 'Kelas 13 (XIII) - Program 4 Tahun',
        ];
    }

    // Static method untuk daftar wali kelas
    public static function listWaliKelas()
    {
        return [
            '1' => 'Budi Santoso, S.Kom.',
            '2' => 'Maya Indah Sari, S.Kom.',
            '3' => 'Rizki Pratama, S.Sn.',
            '4' => 'Siti Rahayu, S.E.',
            '5' => 'Hendra Wijaya, S.Ak.',
            '6' => 'Dewi Anggraeni, S.Pd.',
        ];
    }

    // Static method untuk daftar tahun ajaran
    public static function listTahunAjaran()
    {
        return [
            '2023/2024' => '2023/2024',
            '2022/2023' => '2022/2023',
            '2021/2022' => '2021/2022',
            '2020/2021' => '2020/2021',
        ];
    }

    // Accessor untuk nama jurusan lengkap
    public function getJurusanNamaAttribute()
    {
        return self::listJurusan()[$this->jurusan] ?? $this->jurusan;
    }

    // Accessor untuk nama tingkat lengkap
    public function getTingkatNamaAttribute()
    {
        return self::listTingkat()[$this->tingkat] ?? $this->tingkat;
    }

    // Accessor untuk nama wali kelas
    public function getWaliKelasNamaAttribute()
    {
        return self::listWaliKelas()[$this->wali_kelas] ?? $this->wali_kelas;
    }

    // Scope untuk filter jurusan
    public function scopeFilterJurusan($query, $jurusan)
    {
        if ($jurusan) {
            return $query->where('jurusan', $jurusan);
        }
        return $query;
    }

    // Scope untuk filter tahun ajaran
    public function scopeFilterTahunAjaran($query, $tahun_ajaran)
    {
        if ($tahun_ajaran) {
            return $query->where('tahun_ajaran', $tahun_ajaran);
        }
        return $query;
    }

    // Scope untuk pencarian
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where(function($q) use ($search) {
                $q->where('nama_kelas', 'like', "%{$search}%")
                  ->orWhere('wali_kelas', 'like', "%{$search}%")
                  ->orWhere('ruangan', 'like', "%{$search}%");
            });
        }
        return $query;
    }
}
