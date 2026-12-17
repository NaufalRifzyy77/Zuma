<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('barang_masuk')) {
            Schema::create('barang_masuk', function (Blueprint $table) {
                $table->integer('id_masuk')->autoIncrement();
                $table->integer('id_barang');
                $table->integer('id_user');
                $table->date('tanggal');
                $table->integer('jumlah');

                $table->foreign('id_barang', 'fk_masuk_barang')
                    ->references('id_barang')
                    ->on('barang')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();

                $table->foreign('id_user', 'fk_masuk_user')
                    ->references('id_user')
                    ->on('users')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_masuk');
    }
};
