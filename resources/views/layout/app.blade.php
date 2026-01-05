<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    {{-- JUDUL HALAMAN (Diambil dari child view) --}}
    <title>@yield('judulpage', 'Black Konveksi - Solusi Pakaian Custom')</title>

    {{-- IMPORT BOOTSTRAP CSS (Wajib agar styling Bootstrap berfungsi) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    {{-- CSS KUSTOM (Opsional, jika Anda punya styling sendiri) --}}
    <style>
        /* CSS Tambahan untuk kustomisasi */
        .bg-dark {
            background-color: #212529 !important;
        }
        .bg-warning {
            background-color: #ffc107 !important; /* Warna kuning Bootstrap */
        }
        .relative {
            position: relative;
        }
        .transition-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .transition-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }   

        /* Warna primer kustom agar elegan */
        .text-primary {
        color: #2c3e50 !important; /* Biru gelap elegan */
        }

        .btn-outline-dark:hover {
         background-color: #2c3e50;
        border-color: #2c3e50;
        }   
    </style>
</head>
<body>

    {{-- NAVIGASI BAR (Contoh Navbar Sederhana) --}}
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/">Black Konveksi</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/produk') }}">Produk & Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/tentang-kami') }}">Tentang Kami</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

    
    
    {{-- KONTEN UTAMA (Diisi oleh child view seperti produk.blade.php) --}}
    <main>
        @yield('konten')
    </main>

    {{-- FOOTER (Opsional, jika tidak ada di child view) --}}
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">© 2025 Black Konveksi </p>
    </footer>

    {{-- IMPORT BOOTSTRAP JAVASCRIPT (Wajib agar fitur interaktif seperti navbar toggle/modal berfungsi) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>