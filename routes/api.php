<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DisasterController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Baris di bawah ini akan otomatis menciptakan 5 rute URL sekaligus:
| GET    /api/disasters          (Menampilkan semua data)
| POST   /api/disasters          (Menambah data baru)
| GET    /api/disasters/{id}     (Melihat satu data)
| PUT    /api/disasters/{id}     (Mengubah data)
| DELETE /api/disasters/{id}     (Menghapus data)
|
*/

Route::apiResource('disasters', DisasterController::class);