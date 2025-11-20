<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di Asosiasi Tenaga Administrasi Sekolah (ATAS) Indonesia</title>
    @vite(['resources/js/app.js'])
   <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet"/>

    <style>
        /* Submenu dropdown berwarna putih */
        .dropdown-menu {
            background-color: #ffffff;
            border: 1px solid #ddd;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            display: none; /* sembunyikan default */
        }

        /* Teks submenu hitam */
        .dropdown-item {
            color: #212529;
            transition: background-color 0.2s ease;
        }

        /* Hover submenu: abu-abu muda, teks tetap hitam */
        .dropdown-item:hover {
            background-color: #f1f1f1;
            color: #212529;
        }

        /* Hover untuk munculkan submenu di desktop */
        @media (min-width: 992px) {
            .nav-item.dropdown:hover .dropdown-menu {
                display: block;
            }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100 bg-light">

    {{-- HEADER / NAVBAR --}}
    @include('layouts.navigation')  

    {{-- CONTENT --}}
    <main class="flex-fill">
                {{ $slot }}

    </main>

    {{-- FOOTER --}}
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Asosiasi Tenaga Administrasi Sekolah (ATAS) Indonesia</p>
        </div>
    </footer>

</body>
</html>
