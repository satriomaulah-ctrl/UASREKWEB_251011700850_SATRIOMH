<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desserts', function (Blueprint $table) {
            $table->id('id_dessert');
            $table->string('gambar');
            $table->string('nama_dessert', 100);
            $table->text('komposisi');
            $table->unsignedInteger('harga');
            $table->string('kategori', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desserts');
    }
};
