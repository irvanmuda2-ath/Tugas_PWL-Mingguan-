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
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk');
            $table->decimal('harga', 10,2);
            $table->foreignId('supplier_id') //Membuat kolom supplier_id sebagai foreign key
                  ->constrained('supplier') //menghubungkan ke tabel supplier  ke kolom id
                  ->onDelete('cascade'); //jika data supplier dihapus, data produk ikut terhapus
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
