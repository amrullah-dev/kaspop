<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Halaman baru digambar setelah JavaScript siap, supaya kartu tidak berkedip sebelum animasi masuk.
        Vite::useScriptTagAttributes(['blocking' => 'render']);
    }
}
