<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('barang')) {
            Schema::create('barang', function (Blueprint $table) {
                $table->integer('id_barang')->autoIncrement();
                $table->integer('id_kategori');
                $table->string('kode_barang', 30)->unique();
                $table->string('nama_barang', 100);
                $table->decimal('harga_beli', 12, 2)->default(0.00);
                $table->decimal('harga_jual', 12, 2)->default(0.00);
                $table->integer('stok')->default(0);
                $table->integer('stok_minimum')->default(0);

                $table->foreign('id_kategori', 'fk_barang_kategori')
                    ->references('id_kategori')
                    ->on('kategori')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
