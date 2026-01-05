@extends('layout.app')

@section('judulpage', 'Tentang Kami - Black Konveksi')

@section('konten')
<style>
    /* Gunakan vh (viewport height) agar warna latar memenuhi layar tanpa merusak layout */
    .about-wrapper {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        width: 100%;
        padding: 60px 0;
        margin: 0;
    }

    .glass-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        color: #333 !important;
        margin-bottom: 20px;
    }

    .icon-box {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-weight: bold;
        color: white;
        flex-shrink: 0;
        margin-right: 15px;
    }
</style>

<div class="about-wrapper">
    <div class="container">
        <div class="text-center mb-5 text-white">
            <h1 class="fw-bold display-4">Tentang <span style="color: #ffd700;">Black Konveksi</span></h1>
            <p class="lead">Partner terbaik untuk kebutuhan pakaian berkualitas Anda.</p>
            <div style="height: 4px; width: 80px; background: #ffd700; margin: 10px auto; border-radius: 2px;"></div>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-5 col-md-6">
                <div class="card h-100 glass-card p-4 text-center">
                    <div class="card-body d-flex flex-column align-items-center">
                        <h3 class="fw-bold mb-3 text-dark">Lokasi Workshop</h3>
                        <p class="fs-5 mb-4">
                            Jl. Arja I, Dauh Yeh Cani,<br>
                            Kecamatan Abiansemal, Badung, Bali
                        </p>
                        <a href="https://maps.google.com/?q=Black+Konveksi+Abiansemal" target="_blank" class="btn btn-danger btn-lg px-4" style="border-radius: 30px;">
                             Buka Google Maps
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 col-md-6">
                <div class="card h-100 glass-card p-4">
                    <h3 class="fw-bold mb-4 border-start border-primary border-4 ps-3 text-dark">Hubungi Kami</h3>
                    
                    <div class="list-group list-group-flush">
                        <a href="https://www.instagram.com/black_konveksi/" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center border-0 px-0 mb-2 bg-transparent">
                            <div class="icon-box" style="background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #bc1888);">IG</div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">Instagram</h6>
                                <span class="text-primary small">@black_konveksi</span>
                            </div>
                        </a>

                        <a href="https://www.tiktok.com/@blackkonveksi" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center border-0 px-0 mb-2 bg-transparent">
                            <div class="icon-box bg-dark">TK</div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">TikTok</h6>
                                <span class="text-muted small">@blackkonveksi</span>
                            </div>
                        </a>
                        <div>
                        <a href="mailto:blackkonveksi03@gmail.com" class="list-group-item list-group-item-action d-flex align-items-center border-0 px-0 mb-3 bg-transparent">
                            <div class="icon-box me-3 shadow-sm bg-warning text-dark">EM</div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">Email Bisnis</h6>
                                <span class="text-muted">blackkonveksi03@gmail.com</span>
                            </div>
                        </a>
            
                        <a href="https://wa.me/62881038135061" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center border-0 px-0 bg-transparent">
                            <div class="icon-box bg-success">WA</div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">WhatsApp</h6>
                                <span class="text-success small">+62 881-0381-35061</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div> </div> </div> @endsection