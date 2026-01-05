@extends('layouts.app') 

@section('content')
<div class="container py-4">
    
    {{-- JUDUL HALAMAN --}}
    <h1 class="fw-bold display-6 mb-4 text-center">✨ Jasa Konveksi Profesional & Harga Terbaik ✨</h1>
    
    <p class="lead text-center mb-5">Kami melayani produksi custom untuk seragam, kaos, jaket, dan hoodie dengan kualitas bahan premium dan pengerjaan tepat waktu.</p>

    {{-- TABEL PROMOSI LAYANAN --}}
    <div class="card shadow-sm p-4">
        <h3 class="fw-bold mb-3 text-center text-primary">Daftar Layanan & Penawaran Konveksi</h3>
        
        <table class="table table-striped table-hover mt-3">
            <thead>
                <tr>
                    <th scope="col" style="width: 5%;">No</th>
                    <th scope="col" style="width: 35%;">Layanan Produk</th>
                    <th scope="col" style="width: 45%;">Deskripsi Singkat & Keunggulan</th>
                    <th scope="col" style="width: 15%;" class="text-end">Harga Mulai</th>
                </tr>
            </thead>
            <tbody>
                
                {{-- ITEM 1: Kaos & Polo --}}
                <tr>
                    <th scope="row">1</th>
                    <td>**Kaos & Polo Custom**</td>
                    <td>Bahan Cotton Combed 24s/30s. Bebas pilih sablon (*Rubber, Plastisol*) atau bordir komputer. **Minimum 24 pcs.**</td>
                    <td class="text-end fw-bold text-success">Rp 45.000</td>
                </tr>
                
                {{-- ITEM 2: Jaket & Hoodie --}}
                <tr>
                    <th scope="row">2</th>
                    <td>**Jaket & Hoodie**</td>
                    <td>Bahan Fleece/Baby Terry tebal dan nyaman. Cocok untuk *event* atau *merchandise*. Tersedia model *zipper* atau *pullover*.</td>
                    <td class="text-end fw-bold text-success">Rp 120.000</td>
                </tr>
                
                {{-- ITEM 3: Seragam Kerja --}}
                <tr>
                    <th scope="row">3</th>
                    <td>**Seragam Kerja & Wearpack**</td>
                    <td>Bahan American Drill atau Japan Drill berkualitas tinggi. Desain profesional untuk keperluan kantor, pabrik, atau bengkel.</td>
                    <td class="text-end fw-bold text-success">Rp 150.000</td>
                </tr>
                
                {{-- ITEM 4: Bordir Satuan --}}
                <tr>
                    <th scope="row">4</th>
                    <td>**Jasa Bordir Komputer**</td>
                    <td>Layanan bordir logo/nama satuan hingga partai besar. Hasil rapi, detail, dan kuat. Harga tergantung desain.</td>
                    <td class="text-end fw-bold text-success">Rp 10.000</td>
                </tr>
                
                {{-- ITEM 5: Penawaran Khusus --}}
                <tr>
                    <th scope="row">5</th>
                    <td>**Diskon Komunitas**</td>
                    <td>Potongan harga khusus **10%** untuk pesanan di atas 100 pcs untuk komunitas, organisasi, atau sekolah.</td>
                    <td class="text-end fw-bold text-danger">Potongan 10%</td>
                </tr>

            </tbody>
        </table>
        
        <div class="alert alert-info text-center mt-4" role="alert">
            Semua harga adalah harga mulai (start from). **Silakan hubungi kami untuk mendapatkan estimasi harga dan konsultasi desain GRATIS!**
        </div>
    </div>
    
    {{-- TOMBOL CALL TO ACTION BARU --}}
    <div class="text-center mt-5">
        {{-- TOMBOL BARU: Mengarahkan ke form pemesanan --}}
        <a href="{{ url('/pesan') }}" class="btn btn-warning btn-lg fw-bold shadow-lg me-3">Pesan Sekarang & Isi Form</a>
        
        {{-- TOMBOL CHAT: Mengarahkan ke WhatsApp --}}
        <a href="https://wa.me/62881038135061" target="_blank" class="btn btn-success btn-lg fw-bold shadow-lg">Chat Via WhatsApp</a>
    </div>

</div>
@endsection