<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lahan', function (Blueprint $table) {
            $table->id();
            $table->string('komoditas');
            $table->decimal('luas_ha', 10, 2)->nullable();
            $table->string('kecamatan')->nullable();
            $table->timestamps();
        });

        // Lahan menggunakan tipe spasial Polygon
        DB::statement('ALTER TABLE lahan ADD COLUMN geom geometry(Polygon, 4326)');
    }

    public function down(): void
    {
        Schema::dropIfExists('lahan');
    }
};
