<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('pesanans', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('wa');
        $table->string('produk');
        $table->integer('jumlah');
        $table->string('desain')->nullable(); // Nama file desain
        $table->text('catatan')->nullable();
        $table->string('status')->default('Baru'); // Status pesanan (Baru, Proses, Selesai)
        $table->timestamps();
    });
}
};
