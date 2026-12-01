<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();
            $table->string('judul')->default('Lembaga Pelatihan Kerja Jepang Terpercaya');
            $table->text('paragraf_1');
            $table->text('paragraf_2');
            $table->text('poin');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('about_pages'); }
};