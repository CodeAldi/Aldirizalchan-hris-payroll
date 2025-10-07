<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gaji', function (Blueprint $table) {
            $table->id();
            $table->enum('jabatan', [
                'jse' => 'jse',
                'se' => 'se',
                'sse' => 'sse',
                'psse' => 'psse',
            ]);
            $table->integer('target_penjualan');
            $table->float('gaji_pokok',12,2);
            $table->float('tunjangan_transportasi', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gaji');
    }
};
