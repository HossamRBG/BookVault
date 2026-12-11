<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('bookvault:about', function () {
    $this->info('BookVault is ready to help you care for your library.');
})->purpose('Display a short BookVault message');
