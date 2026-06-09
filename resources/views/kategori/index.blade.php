@extends('layouts.app')

@section('content')



{{-- Judul Halaman dan Tombol Tambah Kategori --}}
<div class="d-flex justify-content-between mb-3">

    {{-- Judul Halaman --}}
    <h3>Daftar Kategori</h3>

    {{-- Tombol menuju halaman tambah kategori --}}
    <a href="/kategori/create"
       class="btn btn-success">
       + Tambah Kategori
    </a>

</div>

{{-- Tabel Data Kategori --}}
<table class="table table-bordered">

    <thead>

        {{-- Header Tabel --}}
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>

    </thead>

    <tbody>

    {{-- Menampilkan data kategori dari database --}}
    @foreach($kategori as $item)

    <tr>

        {{-- Nomor Urut --}}
        <td>{{ $loop->iteration }}</td>

        {{-- Nama Kategori --}}
        <td>{{ $item->nama_kategori }}</td>

        {{-- Deskripsi Kategori --}}
        <td>{{ $item->deskripsi }}</td>

        {{-- Tombol Aksi --}}
        <td>

            {{-- Tombol Edit Kategori --}}
            <a href="/kategori/{{ $item->id }}/edit"
               class="btn btn-warning btn-sm">
                Edit
            </a>

                {{-- Tombol Hapus --}}
                <button
                    class="btn btn-danger btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#hapus{{ $item->id }}">
                    Hapus
                </button>

                {{-- Modal Konfirmasi Hapus --}}
                <div class="modal fade"
                    id="hapus{{ $item->id }}"
                    tabindex="-1">

                    <div class="modal-dialog">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">
                                    Hapus Kategori?
                                </h5>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal">
                                </button>
                            </div>

                            <div class="modal-body">
                                Yakin ingin menghapus kategori
                                <b>{{ $item->nama_kategori }}</b> ?
                            </div>

                            <div class="modal-footer">

                                <button type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                    Batal
                                </button>

                                <form action="/kategori/{{ $item->id }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger">
                                        Ya, Hapus
                                    </button>

                                </form>

                            </div>

                        </div>
                    </div>

                </div>

        </td>

    </tr>

    @endforeach

    </tbody>

</table>

@endsection

