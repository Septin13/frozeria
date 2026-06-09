@extends('layouts.app')

@section('content')

<style>
    .page-title{
        font-weight:700;
        margin-bottom:25px;
    }

    .guide-card{
        border:none;
        border-radius:15px;
        box-shadow:0 4px 15px rgba(0,0,0,.08);
        transition:.3s;
        height:100%;
    }

    .guide-card:hover{
        transform:translateY(-5px);
    }

    .guide-icon{
        font-size:40px;
        margin-bottom:10px;
    }

    .profile-card{
        border:none;
        border-radius:15px;
        box-shadow:0 4px 15px rgba(0,0,0,.08);
    }

    .profile-avatar{
        width:90px;
        height:90px;
        border-radius:50%;
        background:#198754;
        color:white;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:35px;
        margin:auto;
    }
</style>

<h2 class="page-title">
    📖 Panduan Penggunaan Sistem
</h2>

<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="card guide-card border-start border-success border-4">
            <div class="card-body text-center">
                <div class="guide-icon">📦</div>
                <h5>Menambah Barang</h5>
                <p class="text-muted">
                    Klik menu Barang → Tambah Barang →
                    isi data → Simpan.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card guide-card border-start border-warning border-4">
            <div class="card-body text-center">
                <div class="guide-icon">✏️</div>
                <h5>Mengubah Barang</h5>
                <p class="text-muted">
                    Klik tombol Edit pada data barang
                    yang ingin diperbarui.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card guide-card border-start border-danger border-4">
            <div class="card-body text-center">
                <div class="guide-icon">🗑️</div>
                <h5>Menghapus Barang</h5>
                <p class="text-muted">
                    Klik tombol Hapus lalu konfirmasi
                    penghapusan data.
                </p>
            </div>
        </div>
    </div>

</div>

<div class="card profile-card">

    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">
            👨‍🎓 Data Mahasiswa
        </h5>
    </div>

    <div class="card-body">

        <div class="text-center mb-4">

            <div class="profile-avatar">
                👩
            </div>

            <h4 class="mt-3">
                Septin Adinda Ferianti
            </h4>

        </div>

        <div class="row">

            <div class="col-md-4">
                <strong>NIM</strong>
                <p>2331740003</p>
            </div>

            <div class="col-md-4">
                <strong>Kelas</strong>
                <p>TI-3A</p>
            </div>

            <div class="col-md-4">
                <strong>Email</strong>
                <p>sptnadndfa@gmail.com</p>
            </div>

        </div>

    </div>

</div>

@endsection