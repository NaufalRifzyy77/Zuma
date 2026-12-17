<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->integer('id_user')->autoIncrement();
                $table->string('username', 50)->unique();
                $table->string('password', 255);
                $table->string('nama_lengkap', 100);
                $table->enum('role', ['admin', 'pemilik'])->default('admin');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
