@extends('layouts.app')

@section('content')

<style>

    /* Card utama detail barang */
    .product-card{
        border:none;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 10px 25px rgba(0,0,0,.1);
    }

    /* Area foto barang */
    .product-image{
        background:#f8f9fa;
        padding:30px;
        text-align:center;
        height:100%;
    }

    /* Pengaturan gambar */
    .product-image img{
        max-width:100%;
        max-height:300px;
        object-fit:contain;
        transition:.3s;
    }

    /* Efek zoom saat hover */
    .product-image img:hover{
        transform:scale(1.05);
    }

    /* Judul nama barang */
    .info-title{
        font-size:35px;
        font-weight:700;
    }

    /* Card harga jual */
    .price-card{
        background:linear-gradient(135deg,#198754,#20c997);
        color:white;
        border-radius:15px;
        padding:20px;
        margin-bottom:20px;
    }

    /* Item detail barang */
    .detail-item{
        display:flex;
        justify-content:space-between;
        padding:12px 0;
        border-bottom:1px solid #eee;
    }

    /* Label detail */
    .label{
        font-weight:600;
        color:#666;
    }

    /* Isi detail */
    .value{
        font-weight:500;
    }

    /* Badge kategori */
    .badge-custom{
        background:#0d6efd;
        padding:8px 15px;
        border-radius:30px;
        color:white;
    }

</style>

{{-- Tombol kembali ke halaman daftar barang --}}
<a href="{{ route('barang.index') }}"
   class="btn btn-secondary mb-4">
    ← Kembali
</a>

{{-- Card utama detail barang --}}
<div class="card product-card">

    <div class="row g-0">

        {{-- FOTO BARANG --}}
        <div class="col-md-5">

            <div class="product-image">

                {{-- Menampilkan foto barang --}}
                <img src="{{ asset('storage/'.$barang->foto_barang) }}">

            </div>

        </div>

        {{-- INFORMASI DETAIL BARANG --}}
        <div class="col-md-7">

            <div class="p-4">

                {{-- Menampilkan kategori barang --}}
                <span class="badge-custom">
                    {{ $barang->kategori->nama_kategori }}
                </span>

                {{-- Menampilkan nama barang --}}
                <h1 class="info-title mt-3">
                    {{ $barang->nama_barang }}
                </h1>

                {{-- Menampilkan harga jual --}}
                <div class="price-card">

                    <small>Harga Jual</small>

                    <h2>
                        Rp {{ number_format($barang->harga_jual) }}
                    </h2>

                </div>

                {{-- Menampilkan jumlah stok --}}
                <div class="detail-item">
                    <span class="label">Jumlah Stok</span>

                    <span class="value">
                        {{ $barang->jumlah_stok }}
                    </span>
                </div>

                {{-- Menampilkan stok minimum --}}
                <div class="detail-item">
                    <span class="label">Stok Minimum</span>

                    <span class="value">
                        {{ $barang->stok_minimum }}
                    </span>
                </div>

                {{-- Menampilkan satuan barang --}}
                <div class="detail-item">
                    <span class="label">Satuan</span>

                    <span class="value">
                        {{ $barang->satuan }}
                    </span>
                </div>

                {{-- Menampilkan harga beli --}}
                <div class="detail-item">
                    <span class="label">Harga Beli</span>

                    <span class="value">
                        Rp {{ number_format($barang->harga_beli) }}
                    </span>
                </div>

                {{-- Menampilkan berat atau ukuran --}}
                <div class="detail-item">
                    <span class="label">Berat / Ukuran</span>

                    <span class="value">
                        {{ $barang->berat_ukuran }}
                    </span>
                </div>

                {{-- Menampilkan lokasi penyimpanan --}}
                <div class="detail-item">
                    <span class="label">Lokasi Simpan</span>

                    <span class="value">
                        {{ $barang->lokasi_simpan }}
                    </span>
                </div>

                {{-- Menampilkan deskripsi barang --}}
                <div class="mt-4">

                    <h5>Deskripsi</h5>

                    <div class="alert alert-light border">
                        {{ $barang->deskripsi ?? 'Tidak ada deskripsi' }}
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

