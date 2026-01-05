@extends('layouts.app') // Asumsikan Anda menggunakan layout dasar

@section('content')
<div class="container mx-auto px-4 py-16">

    <h2 class="text-4xl font-bold text-center mb-10 text-gray-800">✍️ Form Pemesanan Produk</h2>
    
    <div class="max-w-3xl mx-auto bg-white p-8 md:p-12 rounded-xl shadow-2xl border border-gray-100">

        {{-- Menampilkan pesan sukses atau error --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Menampilkan pesan error validasi --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pesan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Bagian Informasi Pelanggan --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Pemesan</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="wa" class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp (Contoh: 62812...)</label>
                    <input type="text" name="wa" id="wa" value="{{ old('wa') }}" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            {{-- Bagian Detail Produk --}}
            <div>
                <label for="produk" class="block text-sm font-medium text-gray-700 mb-1">Pilih Jenis Produk</label>
                <select name="produk" id="produk" required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 appearance-none">
                    <option value="">-- Pilih Produk --</option>
                    <option value="Kaos & Polo" {{ old('produk') == 'Kaos & Polo' ? 'selected' : '' }}>Kaos & Polo</option>
                    <option value="Jaket & Hoodie" {{ old('produk') == 'Jaket & Hoodie' ? 'selected' : '' }}>Jaket & Hoodie</option>
                    <option value="Seragam & Wearpack" {{ old('produk') == 'Seragam & Wearpack' ? 'selected' : '' }}>Seragam & Wearpack</option>
                    <option value="Bordir Komputer" {{ old('produk') == 'Bordir Komputer' ? 'selected' : '' }}>Bordir Komputer</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Pesanan (Min. 12 pcs)</label>
                    <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah') }}" required min="12"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="desain" class="block text-sm font-medium text-gray-700 mb-1">Upload File Desain (JPG/PNG, Max 2MB)</label>
                    <input type="file" name="desain" id="desain" required 
                           class="w-full border border-gray-300 rounded-lg p-1.5 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
            </div>

            {{-- Bagian Catatan Tambahan --}}
            <div>
                <label for="catatan" class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan (Ukuran, Warna, dll.)</label>
                <textarea name="catatan" id="catatan" rows="4" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('catatan') }}</textarea>
            </div>

            {{-- Tombol Submit --}}
            <div class="text-center pt-4">
                <button type="submit" class="w-full md:w-auto px-8 py-3 bg-yellow-500 text-white font-bold rounded-lg shadow-lg hover:bg-yellow-600 transition duration-300 text-lg">
                    Kirim Pesanan Sekarang
                </button>
            </div>

        </form>
    </div>

</div>
@endsection