<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pelanggan')) {
            Schema::create('pelanggan', function (Blueprint $table) {
                $table->integer('id_pelanggan')->autoIncrement();
                $table->string('nama_lengkap', 100);
                $table->string('email', 100)->unique();
                $table->string('password', 255);
                $table->string('no_hp', 20)->nullable();
                $table->text('alamat')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
