<!DOCTYPE html>
<html>
<head>

    {{-- Judul Website --}}
    <title>Frozeria Stock</title>

    {{-- Responsive untuk Mobile --}}
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        /* Warna background halaman */
        body{
            background-color:#f8f9fa;
        }

        /* Tampilan card */
        .card{
            border-radius:10px;
        }

        /* Logo/Nama Website */
        .navbar-brand{
            font-weight:bold;
        }

        /* Header tabel */
        .table th{
            background:#f1f1f1;
        }

        /* Card statistik dashboard */
        .stat-card{
            text-align:center;
            padding:15px;
        }

        /* Angka statistik */
        .stat-card h3{
            font-weight:bold;
            margin-top:10px;
        }

    </style>

</head>
<body>

{{-- Navbar Menu --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

    <div class="container">

        {{-- Logo Website --}}
        <a class="navbar-brand" href="/">
            Frozeria Stock
        </a>

        {{-- Menu Navigasi --}}
        <div class="navbar-nav ms-auto">

            {{-- Menu Dashboard --}}
            <a href="/"
               class="nav-link">
                Dashboard
            </a>

            {{-- Menu Kategori --}}
            <a href="/kategori"
               class="nav-link">
                Kategori
            </a>

            {{-- Menu Bantuan --}}
            <a href="/bantuan"
               class="nav-link">
                Bantuan
            </a>

            {{-- Menu Barang --}}
            <a href="/barang"
               class="nav-link">
                Barang
            </a>

        </div>

    </div>

</nav>

{{-- Tempat menampilkan isi halaman --}}
<div class="container mt-4">

    @yield('content')

</div>

{{-- Bootstrap Javascript --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '{{ session("success") }}',
    confirmButtonColor: '#198754',
    confirmButtonText: 'OK'
});
</script>
@endif

</body>
</html>

