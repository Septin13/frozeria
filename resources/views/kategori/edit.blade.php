@extends('layouts.app')

@section('content')

{{-- Judul Halaman Edit Kategori --}}
<h3>Edit Kategori</h3>

{{-- Form Update Data Kategori --}}
<form action="/kategori/{{ $kategori->id }}"
      method="POST">

    @csrf

    {{-- Method PUT digunakan untuk update data --}}
    @method('PUT')

    {{-- Input Nama Kategori --}}
    <div class="mb-3">

        <label>Nama Kategori</label>

        <input type="text"
               name="nama_kategori"
               class="form-control"
               value="{{ $kategori->nama_kategori }}">

    </div>

    {{-- Input Deskripsi Kategori --}}
    <div class="mb-3">

        <label>Deskripsi</label>

        <textarea
            name="deskripsi"
            class="form-control">{{ $kategori->deskripsi }}</textarea>

    </div>

    {{-- Tombol Update Data --}}
    <button class="btn btn-primary">
        Update
    </button>

    {{-- Tombol Kembali ke Halaman Kategori --}}
    <a href="/kategori"
       class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection

