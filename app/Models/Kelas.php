<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    // Menentukan nama tabel yang digunakan di database
    protected $table = 'table_kelas';

    // Kolom-kolom yang diizinkan untuk diisi (Mass Assignment)
    protected $fillable = [
        'kode_kelas',
        'kode_mata_kuliah',
        'kode_dosen',
        'hari',
        'jam',
        'tahun_ajaran',
        'ruang_kelas',
        'jumlah_max',
        'jumlah_mahasiswa',
        'semester'
    ];

    /**
     * Daftar Hari yang Valid untuk Database
     * Menggunakan huruf kecil semua agar sesuai dengan CHECK constraint SQLite
     */
    public static function ListHari(){
        return [
            'senin',
            'selasa',
            'rabu',
            'kamis',
            'jumat',
            'sabtu'
        ];
    }

    /**
     * Daftar Jam yang Valid untuk Database
     */
    public static function ListJam(){
        return [
            '08:00 - 09:40',
            '09:50 - 11:30',
            '12:30 - 14:10',
            '17:00 - 18:40',
            '19:00 - 20:40'
        ];
    }
    
    /**
     * Relasi ke Model MataKuliah
     */
    public function mataKuliah() {
        return $this->belongsTo(MataKuliah::class, 'kode_mata_kuliah');
    }

    /**
     * Relasi ke Model Dosen
     */
    public function dosen() {
        return $this->belongsTo(Dosen::class, 'kode_dosen');
    }
}