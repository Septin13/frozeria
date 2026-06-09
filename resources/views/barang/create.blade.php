@extends('layouts.app')

@section('content')

{{-- Menampilkan Error Validasi --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi Kesalahan!</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Card Form Tambah Barang --}}
<div class="card">

    {{-- Judul Form --}}
    <div class="card-header">
        <h4>Tambah Barang</h4>
    </div>

    <div class="card-body">

        {{-- Form tambah barang --}}
        <form action="/barang"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            {{-- Upload Foto Barang --}}
            <div class="mb-3">
                <label>Foto Barang</label>
                <input type="file"
                       name="foto_barang"
                       class="form-control"
                       required>
            </div>

            <div class="row">

                {{-- Input Nama Barang --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Nama Barang</label>
                        <input type="text"
                               name="nama_barang"
                               class="form-control"
                               required>
                    </div>
                </div>

                {{-- Pilih Kategori --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Kategori</label>

                        <select name="kategori_id"
                                class="form-control"
                                required>

                            <option value="">
                                Pilih Kategori
                            </option>

                            {{-- Menampilkan data kategori dari database --}}
                            @foreach($kategori as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->nama_kategori }}
                                </option>
                            @endforeach

                        </select>
                    </div>
                </div>

            </div>

            <div class="row">

                {{-- Input Jumlah Stok --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Jumlah Stok</label>
                        <input type="number"
                               name="jumlah_stok"
                               class="form-control"
                               required>
                    </div>
                </div>

                {{-- Input Stok Minimum --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Stok Minimum</label>
                        <input type="number"
                               name="stok_minimum"
                               class="form-control"
                               required>
                    </div>
                </div>

            </div>

            <div class="row">

                {{-- Input Satuan Barang --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Satuan</label>
                        <input type="text"
                               name="satuan"
                               class="form-control"
                               required>
                    </div>
                </div>

                {{-- Input Berat atau Ukuran Barang --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Berat / Ukuran</label>
                        <input type="text"
                               name="berat_ukuran"
                               class="form-control"
                               required>
                    </div>
                </div>

            </div>

            <div class="row">

                {{-- Input Harga Beli --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Harga Beli</label>
                        <input type="number"
                               name="harga_beli"
                               class="form-control"
                               required>
                    </div>
                </div>

                {{-- Input Harga Jual --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Harga Jual</label>
                        <input type="number"
                               name="harga_jual"
                               class="form-control"
                               required>
                    </div>
                </div>

            </div>

            {{-- Input Lokasi Penyimpanan Barang --}}
            <div class="mb-3">
                <label>Lokasi Simpan</label>
                <input type="text"
                       name="lokasi_simpan"
                       class="form-control"
                       required>
            </div>

            {{-- Input Deskripsi Barang --}}
            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="4"
                          required></textarea>
            </div>

            {{-- Tombol Simpan Data --}}
            <button type="submit"
                    class="btn btn-success">
                Simpan Barang
            </button>

            {{-- Tombol Kembali ke Halaman Barang --}}
            <a href="/barang"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection

