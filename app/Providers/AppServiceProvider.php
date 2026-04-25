<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Route::model('jurusan', Jurusan::class);
        Route::model('mahasiswa', Mahasiswa::class);
        Route::model('matakuliah', Matakuliah::class);

        Route::bind('jurusan', fn($value) => Jurusan::where('id_jurusan', $value)->firstOrFail());
        Route::bind('mahasiswa', fn($value) => Mahasiswa::where('id_mahasiswa', $value)->firstOrFail());
        Route::bind('matakuliah', fn($value) => Matakuliah::where('id_matakuliah', $value)->firstOrFail());
    }
}