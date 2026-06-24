<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GeoJsonController;

// Endpoint API data spasial untuk Leaflet AJAX Fetch
Route::get('/geojson/pengepul', [GeoJsonController::class, 'pengepul']);
Route::get('/geojson/pasar', [GeoJsonController::class, 'pasar']);
Route::get('/geojson/lahan', [GeoJsonController::class, 'lahan']);
Route::get('/geojson/jalan', [GeoJsonController::class, 'jalan']);
