<?php

// File: config/app.php
// Sesuai modul Minggu Ke-10 hal.126
// UBAH: 'locale' => 'id'  dan  'timezone' => 'Asia/Jakarta'

use Illuminate\Support\Facades\Facade;
use Illuminate\Support\ServiceProvider;

return [
    'name'     => env('APP_NAME', 'Projek Toko Online'),
    'env'      => env('APP_ENV', 'production'),
    'debug'    => (bool) env('APP_DEBUG', false),
    'url'      => env('APP_URL', 'http://localhost'),
    'asset_url'=> env('ASSET_URL'),

    // DIUBAH: UTC → Asia/Jakarta (sesuai modul hal.126)
    'timezone' => 'Asia/Jakarta',

    // DIUBAH: en → id (sesuai modul hal.126)
    // Agar pesan validasi tampil dalam Bahasa Indonesia
    'locale'   => 'id',

    'fallback_locale' => 'en',
    'faker_locale'    => 'id_ID',
    'key'             => env('APP_KEY'),
    'cipher'          => 'AES-256-CBC',

    'maintenance' => ['driver' => 'file'],

    'providers' => ServiceProvider::defaultProviders()->merge([
        App\Providers\AppServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        App\Providers\EventServiceProvider::class,
        App\Providers\RouteServiceProvider::class,
    ])->toArray(),

    'aliases' => Facade::defaultAliases()->merge([
        //
    ])->toArray(),
];
