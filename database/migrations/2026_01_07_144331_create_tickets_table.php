<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_pc');
            $table->string('nama_lab');
            $table->string('jenis_kerusakan');
            $table->text('keterangan')->nullable();
            $table->enum('status', [
                'Pending',
                'Sedang Diperbaiki',
                'Selesai'
            ])->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
