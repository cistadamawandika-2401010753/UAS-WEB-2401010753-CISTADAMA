<?php

namespace App\Http\Controllers;

use App\Models\Pesan; 
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesanController extends Controller
{
    public function index() {
        return view('pesan');
    }

    public function store(Request $request) {

        $validatedData = $request->validate([
            'nama'   => 'required|string|max:255',
            'wa'     => 'required|string|max:15',
            'produk' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:12',
            'desain' => 'required|file|mimes:jpg,png,jpeg|max:2048', // Max 2MB
            'catatan'=> 'nullable|string'
        ]);
        $fileName = null;
        
        // 2. UPLOAD FILE DESAIN
        if ($request->hasFile('desain')) {
            $file = $request->file('desain');
            // Membuat nama file yang unik
            $fileName = time() . '_' . $file->getClientOriginalName(); 
            // Simpan ke direktori 'public/desain_pesanan'
            $file->move(public_path('desain_pesanan'), $fileName);
        }
        

       Pesanan::create([
            'nama'    => $validatedData['nama'], 
            'wa'      => $validatedData['wa'],
            'produk'  => $validatedData['produk'],
            'jumlah'  => $validatedData['jumlah'],
            'catatan' => $validatedData['catatan'] ?? null, 
            'desain'  => $fileName,
            'status'  => 'Baru' 
        ]);
    
            // 4. REDIRECT KE WHATSAPP
        $nomorWa = str_replace(['+', ' '], '', $validatedData['wa']);

        $pesanOtomatis = urlencode(
            "Halo, saya *{$validatedData['nama']}* telah mengirim form pesanan untuk produk *{$validatedData['produk']}* sebanyak {$validatedData['jumlah']} pcs. Mohon dicek. Terima kasih!"
        );

        // Redirect ke nomor WhatsApp bisnis Anda (Ganti 628xxxx dengan nomor Anda)
        return redirect()->to('https://wa.me/+62881038135061?text=' . $pesanOtomatis);
        
    }
}
        

        
    

