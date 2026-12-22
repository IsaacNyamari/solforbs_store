<?php

use App\Models\Export;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('sitemap:generate')->hourly()->withoutOverlapping();

Schedule::command('products:images-audit --verify')->dailyAt('03:30')->withoutOverlapping();

Schedule::command('model:prune', ['--model' => [Export::class]])->dailyAt('04:00');

Schedule::command('payments:reconcile')->everyTenMinutes()->withoutOverlapping();

Schedule::command('refunds:sync')->everyMinute()->withoutOverlapping();

// Picks up deployments requested in the admin panel. Must keep running while the
// store is in maintenance mode so that a failed deployment can be retried.
Schedule::command('deploy:run')->everyMinute()->runInBackground()->evenInMaintenanceMode();
