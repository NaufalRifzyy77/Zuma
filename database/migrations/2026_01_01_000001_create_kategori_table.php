<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kategori')) {
            Schema::create('kategori', function (Blueprint $table) {
                $table->integer('id_kategori')->autoIncrement();
                $table->string('nama_kategori', 100);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori');
    }
};
