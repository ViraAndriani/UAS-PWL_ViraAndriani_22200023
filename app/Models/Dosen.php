<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $table = 'table_dosen'; 

    // Kode di bawah ini yang mengizinkan semua data dari form masuk ke database
    protected $fillable = [
        'Fullname', 
        'NIP', 
        'NIDN', 
        'Tempat_Lahir', 
        'Tanggal_Lahir', 
        'Alamat', 
        'Pendidikan_Terakhir', 
        'Jurusan_id'
    ];
}