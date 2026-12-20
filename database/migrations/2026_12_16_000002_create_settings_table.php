<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_desa');
            $table->string('tagline');
            $table->text('alamat');
            $table->string('jam_layanan');
            $table->string('whatsapp', 30);
            $table->string('email');
            $table->text('link_peta');
            $table->json('statistik')->nullable();
            $table->string('banner_foto')->nullable();
            $table->string('sambutan_judul')->nullable();
            $table->text('sambutan_isi')->nullable();
            $table->string('sambutan_nama')->nullable();
            $table->string('sambutan_jabatan')->nullable();
            $table->string('sambutan_foto')->nullable();
            $table->text('profil_ringkas')->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
