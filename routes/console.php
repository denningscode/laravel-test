<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about-mini-tasks', function () {
    $this->comment('Mini Tasks is ready.');
})->purpose('Display a simple Mini Tasks status message.');
