<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('mahasiswa.index', [
            'mahasiswa' => Mahasiswa::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswa.create', []);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->except('_token');

        // Jaring pengaman otomatis untuk mengecilkan huruf teks inputan form
        if (isset($data['jenis_kelamin'])) {
            $data['jenis_kelamin'] = strtolower($data['jenis_kelamin']);
        }
        if (isset($data['status'])) {
            $data['status'] = strtolower($data['status']);
        }
        if (isset($data['agama'])) {
            $data['agama'] = strtolower($data['agama']);
        }

        Mahasiswa::create($data);

        return redirect()->action([MahasiswaController::class, 'index']);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // PERBAIKAN: Mencari berdasarkan kolom NIM, bukan id bawaan
        return Mahasiswa::where('NIM', $id)->first();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // PERBAIKAN: Mengambil data mahasiswa menggunakan klausa where NIM
        return view('mahasiswa.edit', [
            'mahasiswa' => Mahasiswa::where('NIM', $id)->first()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = $request->except('_token', 'id', '_method');

        // Jaring pengaman otomatis saat melakukan edit/update data
        if (isset($data['jenis_kelamin'])) {
            $data['jenis_kelamin'] = strtolower($data['jenis_kelamin']);
        }
        if (isset($data['status'])) {
            $data['status'] = strtolower($data['status']);
        }
        if (isset($data['agama'])) {
            $data['agama'] = strtolower($data['agama']);
        }

        // PERBAIKAN: Melakukan update data berdasarkan NIM
        Mahasiswa::where('NIM', $id)->update($data);

        return redirect()->action([MahasiswaController::class, 'index']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // PERBAIKAN: Menghapus data berdasarkan NIM
        Mahasiswa::where('NIM', $id)->delete();

        return redirect()->action([MahasiswaController::class, 'index']);
    }    
}