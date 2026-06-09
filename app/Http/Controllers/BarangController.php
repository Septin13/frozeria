<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Menampilkan daftar barang
     */
    public function index(Request $request)
    {
        // Mengambil data barang beserta relasi kategori
        $query = Barang::with('kategori');

        // Pencarian berdasarkan nama barang
        if ($request->search) {
            $query->where(
                'nama_barang',
                'like',
                '%' . $request->search . '%'
            );
        }

        // Filter berdasarkan kategori
        if ($request->kategori) {
            $query->where(
                'kategori_id',
                $request->kategori
            );
        }

        // Menjalankan query
        $barang = $query->get();

        // Mengambil semua data kategori
        $kategori = Kategori::all();

        // Menghitung total barang
        $totalBarang = Barang::count();

        // Menghitung total kategori
        $totalKategori = Kategori::count();

        // Menghitung jumlah stok menipis
        $stokMenipis = Barang::where('jumlah_stok', '<', 20)
            ->where('jumlah_stok', '>', 0)
            ->count();

        // Menghitung jumlah stok habis
        $stokHabis = Barang::where('jumlah_stok', 0)
            ->count();

        // Mengirim data ke halaman barang.index
        return view('barang.index', compact(
            'barang',
            'kategori',
            'totalBarang',
            'totalKategori',
            'stokMenipis',
            'stokHabis'
        ));
    }

    /**
     * Menampilkan form tambah barang
     */
    public function create()
    {
        // Mengambil data kategori untuk dropdown
        $kategori = Kategori::all();

        // Menampilkan halaman tambah barang
        return view(
            'barang.create',
            compact('kategori')
        );
    }

    /**
     * Menyimpan data barang baru
     */
    public function store(Request $request)
    {

// Validasi input
$request->validate([
    'foto_barang'   => 'required',
    'kategori_id'   => 'required',
    'nama_barang'   => 'required',
    'jumlah_stok'   => 'required',
    'stok_minimum'  => 'required',
    'satuan'        => 'required',
    'harga_beli'    => 'required',
    'harga_jual'    => 'required',
    'berat_ukuran'  => 'required',
    'lokasi_simpan' => 'required',
    'deskripsi'     => 'required',
],[
    'foto_barang.required'   => 'Foto barang wajib diisi.',
    'kategori_id.required'   => 'Kategori wajib dipilih.',
    'nama_barang.required'   => 'Nama barang wajib diisi.',
    'jumlah_stok.required'   => 'Jumlah stok wajib diisi.',
    'stok_minimum.required'  => 'Stok minimum wajib diisi.',
    'satuan.required'        => 'Satuan wajib diisi.',
    'harga_beli.required'    => 'Harga beli wajib diisi.',
    'harga_jual.required'    => 'Harga jual wajib diisi.',
    'berat_ukuran.required'  => 'Berat / ukuran wajib diisi.',
    'lokasi_simpan.required' => 'Lokasi simpan wajib diisi.',
    'deskripsi.required'     => 'Deskripsi wajib diisi.',
]);

        // Variabel foto default
        $foto = null;

        // Cek apakah ada file foto yang diupload
        if ($request->hasFile('foto_barang')) {

            // Menyimpan foto ke folder storage/app/public/barang
            $foto = $request->file('foto_barang')
                            ->store('barang', 'public');
        }

        // Menyimpan data barang ke database
        Barang::create([
            'kategori_id'   => $request->kategori_id,
            'nama_barang'   => $request->nama_barang,
            'jumlah_stok'   => $request->jumlah_stok,
            'stok_minimum'  => $request->stok_minimum,
            'satuan'        => $request->satuan,
            'harga_beli'    => $request->harga_beli,
            'harga_jual'    => $request->harga_jual,
            'berat_ukuran'  => $request->berat_ukuran,
            'lokasi_simpan' => $request->lokasi_simpan,
            'deskripsi'     => $request->deskripsi,
            'foto_barang'   => $foto,
        ]);

        // Kembali ke halaman daftar barang
       return redirect('/barang')
        ->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail barang
     */
    public function show(string $id)
    {
        // Mengambil data barang berdasarkan id
        $barang = Barang::with('kategori')
                        ->findOrFail($id);

        // Menampilkan halaman detail barang
        return view(
            'barang.show',
            compact('barang')
        );
    }

    /**
     * Menampilkan form edit barang
     */
    public function edit(string $id)
    {
        // Mengambil data barang berdasarkan id
        $barang = Barang::findOrFail($id);

        // Mengambil semua kategori
        $kategori = Kategori::all();

        // Menampilkan halaman edit barang
        return view(
            'barang.edit',
            compact(
                'barang',
                'kategori'
            )
        );
    }

    /**
     * Mengupdate data barang
     */
    public function update(Request $request, string $id)
    {
        // Mengambil data barang berdasarkan id
        $barang = Barang::findOrFail($id);

        // Mengubah data barang
        $barang->update([
            'kategori_id'   => $request->kategori_id,
            'nama_barang'   => $request->nama_barang,
            'jumlah_stok'   => $request->jumlah_stok,
            'stok_minimum'  => $request->stok_minimum,
            'satuan'        => $request->satuan,
            'harga_beli'    => $request->harga_beli,
            'harga_jual'    => $request->harga_jual,
            'berat_ukuran'  => $request->berat_ukuran,
            'lokasi_simpan' => $request->lokasi_simpan,
            'deskripsi'     => $request->deskripsi,
        ]);

        // Kembali ke halaman daftar barang
        return redirect('/barang')
        ->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Menghapus data barang
     */
    public function destroy(string $id)
    {
        // Mengambil data barang berdasarkan id
        $barang = Barang::findOrFail($id);

        // Menghapus data barang
        $barang->delete();

        // Kembali ke halaman daftar barang
       return redirect('/barang')
            ->with('success', 'Barang berhasil dihapus!');
    }
}

