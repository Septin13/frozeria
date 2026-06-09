@extends('layouts.app')

@section('content')

{{-- Judul Halaman Tambah Kategori --}}
<h3>Tambah Kategori</h3>

{{-- Form Tambah Kategori --}}
<form action="/kategori" method="POST">

    @csrf

    {{-- Input Nama Kategori --}}
    <div class="mb-3">

        <label>Nama Kategori</label>

        <input type="text"
               name="nama_kategori"
               class="form-control">

    </div>

    {{-- Input Deskripsi Kategori --}}
    <div class="mb-3">

        <label>Deskripsi</label>

        <textarea
            name="deskripsi"
            class="form-control"></textarea>

    </div>

    {{-- Tombol Simpan Data Kategori --}}
    <button class="btn btn-success">
        Simpan
    </button>

    {{-- Tombol Kembali ke Halaman Kategori --}}
    <a href="/kategori"
       class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection

