@extends('layout.app')

@section('konten')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
                <div class="row g-0">
                    <div class="col-md-6 bg-light d-flex align-items-center justify-content-center p-5">
                        <img src="{{ asset($item['gambar']) }}" class="img-fluid rounded shadow" style="max-height: 400px; object-fit: contain;">
                    </div>
                    
                    <div class="col-md-6 p-5 d-flex flex-column justify-content-center">
                        <nav aria-label="breadcrumb" class="mb-3">
                            <ol class="breadcrumb small">
                                <li class="breadcrumb-item"><a href="{{ url('/produk') }}" class="text-decoration-none">Katalog</a></li>
                                <li class="breadcrumb-item active">{{ $item['nama'] }}</li>
                            </ol>
                        </nav>

                        <h1 class="fw-bold display-5 mb-2">{{ $item['nama'] }}</h1>
                        <h2 class="text-success fw-bold mb-4">{{ $item['harga'] }}</h2>
                        
                        <div class="mb-4">
                            <h5 class="fw-bold text-dark">Deskripsi Produk:</h5>
                            <p class="fs-5 text-muted">{{ $item['deskripsi'] }}</p>
                        </div>

                        <hr class="mb-4">

                        <div class="d-grid gap-3">
                            <a href="https://wa.me/628123456789?text=Halo Black Konveksi, saya tertarik dengan {{ $item['nama'] }}" 
                               target="_blank" class="btn btn-dark btn-lg py-3 rounded-pill fw-bold shadow">
                                <i class="fab fa-whatsapp me-2"></i> Pesan Sekarang
                            </a>
                            <a href="{{ url('/produk') }}" class="btn btn-outline-secondary py-2 rounded-pill">
                                Kembali ke Katalog
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection