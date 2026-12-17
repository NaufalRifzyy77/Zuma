<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('penjualan_langsung')) {
            Schema::create('penjualan_langsung', function (Blueprint $table) {
                $table->integer('id_penjualan')->autoIncrement();
                $table->integer('id_barang');
                $table->integer('id_user');
                $table->date('tanggal');
                $table->integer('jumlah');

                $table->foreign('id_barang', 'fk_penjualan_barang')
                    ->references('id_barang')
                    ->on('barang')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();

                $table->foreign('id_user', 'fk_penjualan_user')
                    ->references('id_user')
                    ->on('users')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan_langsung');
    }
};
