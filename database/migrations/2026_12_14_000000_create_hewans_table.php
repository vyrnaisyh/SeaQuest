<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hewans', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->unsignedInteger('urutan');
            $table->string('nama');
            $table->string('nama_latin');
            $table->string('tagline');
            $table->string('gambar');
            $table->text('ciri_fisik');
            $table->text('habitat');
            $table->text('makanan');
            $table->text('peran');
            $table->text('fakta');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hewans');
    }
};
