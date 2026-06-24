<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengepul', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('komoditas');
            $table->decimal('harga_beli', 10, 2)->nullable();
            $table->string('foto')->nullable();
            $table->string('kecamatan')->nullable();
            $table->text('geom')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengepul');
    }
};
