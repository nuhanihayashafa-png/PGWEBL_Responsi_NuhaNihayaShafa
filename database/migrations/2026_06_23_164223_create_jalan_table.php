<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jalan', function (Blueprint $table) {
            $table->id();
            $table->string('kondisi');
            $table->decimal('panjang_km', 8, 2)->nullable();
            $table->string('kecamatan')->nullable();
            $table->timestamps();
        });

        // Jalan menggunakan tipe spasial LineString
        DB::statement('ALTER TABLE jalan ADD COLUMN geom geometry(LineString, 4326)');
    }

    public function down(): void
    {
        Schema::dropIfExists('jalan');
    }
};
