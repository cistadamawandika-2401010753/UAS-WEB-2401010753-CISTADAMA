@extends('layout.app')

@section('konten')
<style>
    .katalog-header { padding: 30px 0; text-center: center; }
    .card-layanan {
        border: none;
        border-radius: 12px;
        transition: 0.3s;
        height: 100%;
        overflow: hidden;
        position: relative;
    }
    .card-layanan:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    
    .content-wrapper {
        display: flex;
        padding: 20px;
        align-items: center;
        justify-content: space-between;
        height: 100%;
    }
    .text-section { flex: 1; padding-right: 10px; }
    .img-section { 
        width: 130px; 
        height: 130px; 
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .img-section img {
        width: 100%; 
        height: 100%;
        object-fit: contain; 
        /* Memberikan sedikit efek bayangan pada gambar produk agar lebih nyata */
        filter: drop-shadow(0 5px 10px rgba(0,0,0,0.1));
    }
    
    .btn-detail-custom {
        background: white;
        border: 1px solid #ccc;
        color: #333;
        font-size: 0.8rem;
        padding: 5px 0;
        width: 100%;
        margin-top: 10px;
        border-radius: 4px;
    }
    .promo-badge {
        position: absolute; 
        top: -02px;    
        right: 10px; 
        background: #ef4444; 
        color: white;
        font-size: 0.65rem; 
        padding: 4px 10px; 
        border-radius: 4px;
        font-weight: bold;
        z-index: 10;  
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
</style>

<style>
    /* Membuat teks judul menjadi gradasi */
    .text-gradient {
        background: linear-gradient(to right, #212529, #495057, #212529);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: 1px;
    }

    /* Membuat garis dekoratif di bawah judul */
    .title-separator {
        width: 80px;
        height: 4px;
        background: #212529; /* Warna hitam sesuai tema Black Konveksi */
        margin: 0 auto;
        border-radius: 10px;
    }
    .img-section { 
        /* Kunci ukuran agar tetap kotak (persegi) */
        width: 250px; 
        height: 300px; 
        
        /* Pastikan gambar tidak meluap keluar */
        overflow: hidden; 
        border-radius: 8px; /* Sudut gambar agak melengkung supaya cantik */
        
        /* Posisi tetap di kanan teks */
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0; /* Mencegah gambar menyusut saat teks terlalu panjang */
    }

    .img-section img {
        width: 150%; 
        height: 150%;
        
        /* KUNCI UTAMA: Agar gambar tetap proporsional dan tidak gepeng */
        object-fit: cover; 
        
        /* Opsional: Tambahkan sedikit bayangan pada foto produk */
        filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
    }
</style>
<style>
    .btn-detail-custom {
        background: white;
        color: #333;
        border: 1px solid #ddd;
        transition: all 0.2s ease;
        font-weight: bold;
    }

    .btn-detail-custom:hover {
        background: #f8f9fa; 
        color: #000;
        border-color: #bbb;
        transform: scale(1.02); 
    }
</style>
<div class="text-center mt-5 mb-5">
    <h1 class="fw-bold display-3" style="background: linear-gradient(135deg, #212529 0%, #495057 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: -1px;">
        Katalog Layanan Kami
    </h1>
    <div style="width: 100px; height: 5px; background: #212529; margin: 15px auto; border-radius: 10px;"></div>
    <p class="text-muted fs-5 text-uppercase fw-semibold" style="letter-spacing: 3px;">Premium Quality Output</p>
</div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach($produk as $id => $p)
        <div class="col">
            <div class="card card-layanan shadow-sm" style="background: {{ $p['tema'] }}; color: {{ $p['aksen'] }}">
                @if($id == 6) <div class="promo-badge">DISKON KHUSUS</div> @endif
                
                <div class="content-wrapper">
                    <div class="text-section">
                    <h4 class="fw-bold mb-2 fs-4">{{ $p['nama'] }}</h4>
    
                    <p style="opacity: 0.9;" class="mb-4 fs-6">{{ Str::limit($p['deskripsi'], 60) }}</p>
    
             <div class="d-flex justify-content-between align-items-center">
                <span class="fs-6">Mulai dari:</span>
                <span class="fw-bold fs-3">{{ $p['harga'] }}</span>
    </div>
</div>
                    
                    <div class="img-section">
                        <img src="{{ asset($p['gambar']) }}" alt="">
                    </div>
                </div>
                
               <div class="px-3 pb-3">
            <a href="{{ url('/produk/'.$id) }}" class="btn btn-detail-custom d-flex align-items-center justify-content-center text-decoration-none">
            Lihat Detail
             </a>
</div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection