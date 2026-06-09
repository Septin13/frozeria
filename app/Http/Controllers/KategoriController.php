<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    /**
     * Menampilkan seluruh data kategori
     */
    public function index()
    {
        // Mengambil semua data kategori dari database
        $kategori = Kategori::all();

        // Mengirim data ke halaman kategori/index.blade.php
        return view('kategori.index', compact('kategori'));
    }

    /**
     * Menampilkan form tambah kategori
     */
    public function create()
    {
        // Menampilkan halaman form tambah kategori
        return view('kategori.create');
    }

    /**
     * Menyimpan data kategori baru
     */
    public function store(Request $request)
    {
        // Menyimpan data kategori ke database
        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi
        ]);

        // Kembali ke halaman daftar kategori
        return redirect('/kategori')
       ->with('success', 'Data kategori berhasil disimpan!');
    }

    /**
     * Menampilkan detail kategori
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Menampilkan form edit kategori
     */
    public function edit(string $id)
    {
        // Mencari kategori berdasarkan ID
        $kategori = Kategori::findOrFail($id);

        // Mengirim data kategori ke halaman edit
        return view('kategori.edit', compact('kategori'));
    }

    /**
     * Mengupdate data kategori
     */
    public function update(Request $request, string $id)
    {
        // Mencari kategori berdasarkan ID
        $kategori = Kategori::findOrFail($id);

        // Mengubah data kategori
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        // Kembali ke halaman daftar kategori
        return redirect('/kategori');
    }

    /**
     * Menghapus data kategori
     */
    public function destroy(string $id)
    {
        // Mencari kategori berdasarkan ID
        $kategori = Kategori::findOrFail($id);

        // Menghapus kategori dari database
        $kategori->delete();

        // Kembali ke halaman daftar kategori
        return redirect('/kategori')
        ->with('success', 'Kategori berhasil dihapus!');
    }
}