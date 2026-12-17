<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('keranjang')) {
            Schema::create('keranjang', function (Blueprint $table) {
                $table->integer('id_keranjang')->autoIncrement();
                $table->integer('id_pelanggan');
                $table->integer('id_barang');
                $table->integer('jumlah');

                $table->foreign('id_pelanggan', 'fk_keranjang_pelanggan')
                    ->references('id_pelanggan')
                    ->on('pelanggan')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();

                $table->foreign('id_barang', 'fk_keranjang_barang')
                    ->references('id_barang')
                    ->on('barang')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjang');
    }
};
