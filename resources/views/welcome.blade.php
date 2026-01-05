@extends('layout.app')
@section('judulpage','Konveksi Profesional')


@section('konten')
<section class="relative text-white py-5" style="background: url('https://source.unsplash.com/1600x900/?textile,tailor') center/cover no-repeat, linear-gradient(to right, #343a40, #495057);">
    <div class="container text-center py-5" style="backdrop-filter: brightness(0.4);">
        <h1 class="fw-bold display-4">Black Konveksi</h1>
        <p class="lead mt-3">Spesialis pembuatan seragam, kaos, jaket, hoodie, dan wearpack dengan kualitas premium & harga terbaik</p>
        <a href="#layanan" class="btn btn-warning btn-lg mt-4">Lihat Layanan Kami</a>
    </div>
</section>



<section class="py-5" id="layanan">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Layanan & Produk</h2>
        <div class="row g-4">

            {{-- Kartu 1: Kaos & Polo --}}
            <div class="col-md-3">
                <div class="card shadow p-3 h-100">
                    {{-- Tambahkan Gambar di SINI --}}
                    <img src="{{ asset('images/kaos.jpg') }}" 
                         class="card-img-top mx-auto mb-3 rounded" 
                         alt="Kaos & Polo" 
                         style="max-width: 100%; height: 300px; object-fit: cover;">
                         
                    <h5 class="mt-3 fw-bold">Kaos & Polo</h5>
                    <p>Custom sablon & bordir, bahan cotton combed & premium.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow p-3">
                    <img src="{{ asset('images/jakethoodie.jpg') }}" 
                         class="card-img-top mx-auto mb-3 rounded" 
                         alt="Jaket & Hoodie" 
                         style="max-width: 100%; height: 300px; object-fit: cover;">
                    <h5 class="mt-3 fw-bold">Jaket & Hoodie</h5>
                    <p>Bahan fleece, baby terry, parasut, waterproof, dan premium lainnya.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow p-3">
                 <img src="{{ asset('images/totebag.jpg') }}"
                         class="card-img-top mx-auto mb-3 rounded" 
                         alt="Jaket & Hoodie" 
                         style="max-width: 100%; height: 300px; object-fit: cover;">
                    <h5 class="mt-3 fw-bold">Totebag</h5>
                    <p>Totebag sangat populer sebagai souvenir untuk berbagai acara atau sebagai produk merchandise. 
                </div>
            </div>

            <div class="col-md-3">
                 <div class="card shadow p-3">
                <img src="{{ asset('images/slayer.jpg') }}"
                         class="card-img-top mx-auto mb-3 rounded" 
                         alt="Jaket & Hoodie" 
                         style="max-width: 100%; height: 300px; object-fit: cover;">
                    <h5 class="mt-3 fw-bold">Totebag</h5>
                    <p> Produk ini dapat digunakan oleh pria maupun wanita dari segala usia.
                </div>
            </div>

        </div>
    </div>
</section>

{{-- === BAGIAN FORM PEMESANAN YANG DIREVISI (Bootstrap 5) === --}}
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold mb-4 text-center">Form Pemesanan</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- Handling Success/Error Message --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        Mohon periksa kembali inputan Anda:
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pesan.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 p-md-5 rounded shadow-sm">
                    @csrf
                    
                    <div class="row g-3">
                        {{-- Nama Pemesan --}}
                        <div class="col-md-6">
                            <label for="nama" class="form-label">Nama Pemesan</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" placeholder="Nama Lengkap Anda" value="{{ old('nama') }}" required>
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- No WhatsApp --}}
                        <div class="col-md-6">
                            <label for="wa" class="form-label">No WhatsApp</label>
                            <input type="text" class="form-control @error('wa') is-invalid @enderror" id="wa" name="wa" placeholder="Contoh: 62812xxxxxx" value="{{ old('wa') }}" required>
                            @error('wa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Jenis Produk --}}
                        <div class="col-md-6">
                            <label for="produk" class="form-label">Jenis Produk</label>
                            <select class="form-select @error('produk') is-invalid @enderror" id="produk" name="produk" required>
                                <option value="">Pilih Jenis Produk</option>
                                <option value="Kaos & Polo" {{ old('produk') == 'Kaos & Polo' ? 'selected' : '' }}>Kaos & Polo</option>
                                <option value="Jaket & Hoodie" {{ old('produk') == 'Jaket & Hoodie' ? 'selected' : '' }}>Jaket & Hoodie</option>
                                <option value="Seragam & Wearpack" {{ old('produk') == 'Seragam & Wearpack' ? 'selected' : '' }}>Seragam & Wearpack</option>
                                <option value="Bordir Komputer" {{ old('produk') == 'Bordir Komputer' ? 'selected' : '' }}>Bordir Komputer</option>
                            </select>
                            @error('produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        {{-- Jumlah Pesanan --}}
                        <div class="col-md-6">
                            <label for="jumlah" class="form-label">Jumlah Pesanan (Min. 12 pcs)</label>
                            <input type="number" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" placeholder="Contoh: 50" value="{{ old('jumlah') }}" required min="12">
                            @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Catatan Tambahan --}}
                        <div class="col-12">
                            <label for="catatan" class="form-label">Catatan Tambahan (Warna, Ukuran, Logo, dll.)</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Contoh: Warna Hitam, Ukuran campur S, M, L, Logo di dada kiri.">{{ old('catatan') }}</textarea>
                        </div>
                        
                        {{-- File Desain --}}
                        <div class="col-12">
                            <label for="desain" class="form-label">Upload File Desain (JPG/PNG, Max 2MB)</label>
                            <input class="form-control @error('desain') is-invalid @enderror" type="file" id="desain" name="desain" required>
                            @error('desain') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Tombol Submit --}}
                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold">Kirim Pesanan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-warning text-dark text-center">
    <h2 class="fw-bold">Siap Produksi Mulai dari 12 pcs!</h2>
    <p class="mt-2">Konsultasikan kebutuhan Anda secara gratis</p>
</section>



@endsection