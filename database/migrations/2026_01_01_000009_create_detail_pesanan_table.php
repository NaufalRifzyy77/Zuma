<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('detail_pesanan')) {
            Schema::create('detail_pesanan', function (Blueprint $table) {
                $table->integer('id_detail_pesanan')->autoIncrement();
                $table->integer('id_pesanan');
                $table->integer('id_barang');
                $table->integer('jumlah');
                $table->decimal('harga_satuan', 12, 2);

                $table->foreign('id_pesanan', 'fk_detail_pesanan')
                    ->references('id_pesanan')
                    ->on('pesanan')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();

                $table->foreign('id_barang', 'fk_detail_barang')
                    ->references('id_barang')
                    ->on('barang')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
