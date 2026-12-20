<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Sauvegarde quotidienne (nécessite le cron « schedule:run », voir docs/DEPLOIEMENT.md).
Schedule::command('app:backup --keep=14')->dailyAt('02:30')->onOneServer()->withoutOverlapping();
// Nettoyage des jetons de réinitialisation expirés.
Schedule::command('auth:clear-resets')->daily();
