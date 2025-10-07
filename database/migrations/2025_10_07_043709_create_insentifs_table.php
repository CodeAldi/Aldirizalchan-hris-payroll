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
        Schema::create('insentif', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('unit_id');
            $table->enum('jabatan', [
                'jse' => 'jse',
                'se' => 'se',
                'sse' => 'sse',
                'psse' => 'psse',
            ]);
            $table->float('insentif',14);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insentif');
    }
};
