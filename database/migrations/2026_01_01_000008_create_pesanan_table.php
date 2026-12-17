<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pesanan')) {
            Schema::create('pesanan', function (Blueprint $table) {
                $table->integer('id_pesanan')->autoIncrement();
                $table->integer('id_pelanggan');
                $table->integer('id_user')->nullable();
                $table->dateTime('tanggal_pesan')->useCurrent();
                $table->decimal('total', 12, 2)->default(0.00);
                $table->string('status_pesanan', 30)->default('baru');
                $table->string('status_verifikasi', 30)->default('belum diverifikasi');

                $table->foreign('id_pelanggan', 'fk_pesanan_pelanggan')
                    ->references('id_pelanggan')
                    ->on('pelanggan')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();

                $table->foreign('id_user', 'fk_pesanan_user')
                    ->references('id_user')
                    ->on('users')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
