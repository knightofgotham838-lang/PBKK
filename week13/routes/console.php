<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('halo:greet {nama=Dunia} {--lang=id}', function (string $nama) {
    $studio = app(\App\Services\GreetingStudioService::class);
    $this->info($studio->formatGreeting($nama, (string) $this->option('lang')));
})->purpose('Tampilkan sapaan Studio Halo melalui Artisan CLI');
