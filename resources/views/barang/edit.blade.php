@extends('layouts.app')

@section('content')

{{-- Card Form Edit Barang --}}
<div class="card">

    {{-- Judul Halaman --}}
    <div class="card-header">
        <h4>Edit Barang</h4>
    </div>

    <div class="card-body">

        {{-- Form Update Data Barang --}}
        <form action="{{ route('barang.update', $barang->id) }}"
              method="POST">

            @csrf

            {{-- Method PUT digunakan untuk update data --}}
            @method('PUT')

            {{-- Input Nama Barang --}}
            <div class="mb-3">
                <label>Nama Barang</label>
                <input type="text"
                       name="nama_barang"
                       class="form-control"
                       value="{{ $barang->nama_barang }}">
            </div>

            {{-- Pilih Kategori Barang --}}
            <div class="mb-3">
                <label>Kategori</label>

                <select name="kategori_id"
                        class="form-control">

                    {{-- Menampilkan daftar kategori dari database --}}
                    @foreach($kategori as $item)

                        <option value="{{ $item->id }}"
                            {{ $barang->kategori_id == $item->id ? 'selected' : '' }}>

                            {{ $item->nama_kategori }}

                        </option>

                    @endforeach

                </select>
            </div>

            {{-- Input Jumlah Stok --}}
            <div class="mb-3">
                <label>Jumlah Stok</label>
                <input type="number"
                       name="jumlah_stok"
                       class="form-control"
                       value="{{ $barang->jumlah_stok }}">
            </div>

            {{-- Input Stok Minimum --}}
            <div class="mb-3">
                <label>Stok Minimum</label>
                <input type="number"
                       name="stok_minimum"
                       class="form-control"
                       value="{{ $barang->stok_minimum }}">
            </div>

            {{-- Input Satuan Barang --}}
            <div class="mb-3">
                <label>Satuan</label>
                <input type="text"
                       name="satuan"
                       class="form-control"
                       value="{{ $barang->satuan }}">
            </div>

            {{-- Input Harga Beli --}}
            <div class="mb-3">
                <label>Harga Beli</label>
                <input type="number"
                       name="harga_beli"
                       class="form-control"
                       value="{{ $barang->harga_beli }}">
            </div>

            {{-- Input Harga Jual --}}
            <div class="mb-3">
                <label>Harga Jual</label>
                <input type="number"
                       name="harga_jual"
                       class="form-control"
                       value="{{ $barang->harga_jual }}">
            </div>

            {{-- Tombol Simpan Perubahan --}}
            <button type="submit"
                    class="btn btn-warning">
                Update Barang
            </button>

            {{-- Tombol Kembali ke Halaman Daftar Barang --}}
            <a href="{{ route('barang.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection