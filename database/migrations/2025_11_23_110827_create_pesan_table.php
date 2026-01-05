<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('Pesan', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('wa');
        $table->string('produk');
        $table->integer('jumlah');
        $table->text('catatan')->nullable();
        $table->string('desain');
        $table->timestamps();
    });
}

};
