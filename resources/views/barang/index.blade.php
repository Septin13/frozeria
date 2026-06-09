@extends('layouts.app')

@section('content')

{{-- Judul Halaman dan Tombol Tambah Barang --}}
<div class="d-flex justify-content-between align-items-center mb-3">

    {{-- Judul Halaman --}}
    <h2>Daftar Barang</h2>

    {{-- Tombol menuju halaman tambah barang --}}
    <a href="/barang/create" class="btn btn-success">
        + Tambah Barang
    </a>

</div>

{{-- CARD DASHBOARD --}}
<div class="row mb-4">

    {{-- Card Total Barang --}}
    <div class="col-md-3">
        <div class="card bg-primary text-white shadow-sm">
            <div class="card-body text-center">
                <h6>Total Barang</h6>
                <h3>{{ $totalBarang }}</h3>
            </div>
        </div>
    </div>

    {{-- Card Total Kategori --}}
    <div class="col-md-3">
        <div class="card bg-success text-white shadow-sm">
            <div class="card-body text-center">
                <h6>Total Kategori</h6>
                <h3>{{ $totalKategori }}</h3>
            </div>
        </div>
    </div>

    {{-- Card Stok Menipis --}}
    <div class="col-md-3">
        <div class="card bg-warning shadow-sm">
            <div class="card-body text-center">
                <h6>Stok Menipis</h6>
                <h3>{{ $stokMenipis }}</h3>
            </div>
        </div>
    </div>

    {{-- Card Stok Habis --}}
    <div class="col-md-3">
        <div class="card bg-danger text-white shadow-sm">
            <div class="card-body text-center">
                <h6>Stok Habis</h6>
                <h3>{{ $stokHabis }}</h3>
            </div>
        </div>
    </div>

</div>

{{-- Form Pencarian dan Filter --}}
<div class="row mb-3">

    {{-- Form Cari Barang --}}
    <div class="col-md-8">

        <form method="GET" action="{{ url('/barang') }}">

            <div class="input-group">

                {{-- Input Nama Barang --}}
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama barang..."
                       value="{{ request('search') }}">

                {{-- Tombol Cari --}}
                <button type="submit"
                        class="btn btn-primary">
                    Cari
                </button>

            </div>

        </form>

    </div>

    {{-- Filter Berdasarkan Kategori --}}
    <div class="col-md-4">

        <form method="GET" action="{{ url('/barang') }}">

            <select name="kategori"
                    class="form-control"
                    onchange="this.form.submit()">

                <option value="">
                    Semua Kategori
                </option>

                {{-- Menampilkan daftar kategori --}}
                @foreach($kategori as $k)

                    <option value="{{ $k->id }}"
                        {{ request('kategori') == $k->id ? 'selected' : '' }}>

                        {{ $k->nama_kategori }}

                    </option>

                @endforeach

            </select>

        </form>

    </div>

</div>

{{-- Tabel Data Barang --}}
<table class="table table-bordered table-hover">

    <thead>

        {{-- Header Tabel --}}
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Harga Jual</th>
            <th>Aksi</th>
        </tr>

    </thead>

    <tbody>

    {{-- Menampilkan data barang --}}
    @forelse($barang as $item)

    <tr>

        {{-- Nomor --}}
        <td>{{ $loop->iteration }}</td>

        {{-- Foto Barang --}}
        <td>
            @if($item->foto_barang)
                <img src="{{ asset('storage/'.$item->foto_barang) }}"
                     width="120"
                     class="img-thumbnail">
            @else
                <span class="text-danger">
                    Tidak ada foto
                </span>
            @endif
        </td>

        {{-- Nama Barang --}}
        <td>{{ $item->nama_barang }}</td>

        {{-- Kategori --}}
        <td>{{ $item->kategori->nama_kategori }}</td>

        {{-- Menampilkan stok dengan warna berbeda --}}
        <td>

            {{-- Jika stok kurang dari atau sama dengan stok minimum --}}
            @if($item->jumlah_stok <= $item->stok_minimum)

                <span class="badge bg-danger">
                    {{ $item->jumlah_stok }}
                </span>

            {{-- Jika stok masih aman --}}
            @else

                <span class="badge bg-success">
                    {{ $item->jumlah_stok }}
                </span>

            @endif

        </td>

        {{-- Harga Jual --}}
        <td>
            Rp {{ number_format($item->harga_jual) }}
        </td>

        {{-- Tombol Aksi --}}
        <td>

            {{-- Tombol melihat detail barang --}}
            <a href="{{ route('barang.show', $item->id) }}"
               class="btn btn-info btn-sm me-1">
                Detail
            </a>

            {{-- Tombol mengubah data barang --}}
            <a href="{{ route('barang.edit', $item->id) }}"
               class="btn btn-warning btn-sm me-1">
                Edit
            </a>

            {{-- Tombol membuka modal hapus --}}
            <button
                class="btn btn-danger btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#hapus{{ $item->id }}">
                Hapus
            </button>

            {{-- Modal Konfirmasi Hapus Barang --}}
            <div class="modal fade"
                 id="hapus{{ $item->id }}"
                 tabindex="-1">

                <div class="modal-dialog">

                    <div class="modal-content">

                        {{-- Header Modal --}}
                        <div class="modal-header">
                            <h5 class="modal-title">
                                Hapus Barang?
                            </h5>
                        </div>

                        {{-- Isi Pesan Konfirmasi --}}
                        <div class="modal-body">
                            Yakin ingin menghapus
                            <b>{{ $item->nama_barang }}</b> ?
                        </div>

                        {{-- Tombol Aksi Modal --}}
                        <div class="modal-footer">

                            {{-- Tombol Batal --}}
                            <button type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                Batal
                            </button>

                            {{-- Form Hapus Data --}}
                            <form action="{{ route('barang.destroy',$item->id) }}"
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

    @empty

    {{-- Jika barang tidak ditemukan --}}
    <tr>
        <td colspan="7">

            <div class="alert alert-danger text-center mb-0">
                ❌ Barang yang Anda cari tidak ditemukan.
            </div>

        </td>
    </tr>

    @endforelse

    </tbody>

</table>

@endsection

