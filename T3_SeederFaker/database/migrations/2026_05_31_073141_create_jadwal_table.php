<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('dosen_id');
            $table->unsignedBigInteger('matakuliah_id');

            $table->string('hari');
            $table->string('jam');
            $table->string('ruangan');

            $table->timestamps();

            $table->foreign('dosen_id')
                  ->references('id')
                  ->on('dosen')
                  ->onDelete('cascade');

            $table->foreign('matakuliah_id')
                  ->references('id')
                  ->on('matakuliah')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};