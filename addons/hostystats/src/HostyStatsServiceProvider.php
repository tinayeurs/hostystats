<?php

namespace App\Addons\HostyStats;

use Illuminate\Support\ServiceProvider;

use App\Addons\HostyStats\Controllers\DashboardController;
use App\Addons\HostyStats\Controllers\CategoryController;
use App\Addons\HostyStats\Controllers\MonitorController;
use App\Addons\HostyStats\Controllers\MaintenanceController;

class HostyStatsServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        if (!is_installed()) {
            return;
        }

        $base = base_path('addons/hostystats');

        $this->loadViewsFrom($base.'/views', 'hostystats');
        $this->loadTranslationsFrom($base.'/lang', 'hostystats');
        $this->loadMigrationsFrom($base.'/database/migrations');

        
        if ($this->app->bound('settings')) {
            $this->app['settings']->addCard(
                'hostystats',
                'hostystats::lang.title',
                'hostystats::lang.description',
                40,
                null,
                true,
                2,
                'bi bi-activity'
            );

            $items = [
                'dashboard' => ['bi bi-speedometer2', [DashboardController::class, 'index']],
                'monitors' => ['bi bi-broadcast', [MonitorController::class, 'index']],
                'categories' => ['bi bi-folder2-open', [CategoryController::class, 'index']],
                'maintenance' => ['bi bi-tools', [MaintenanceController::class, 'edit']],
            ];

            foreach ($items as $key => [$icon, $action]) {
                $this->app['settings']->addCardItem(
                    'hostystats',
                    'hostystats_'.$key,
                    'hostystats::lang.nav.'.$key,
                    'hostystats::lang.'.$key.'.subheading',
                    $icon,
                    $action,
                    null
                );
            }
        }

        if (file_exists($base.'/routes/web.php')) require $base.'/routes/web.php';
        if (file_exists($base.'/routes/admin.php')) require $base.'/routes/admin.php';
        if (file_exists($base.'/routes/api.php')) require $base.'/routes/api.php';

        if ($this->app->runningInConsole()) {
            $this->commands([
                \App\Addons\HostyStats\Console\HostyStatsCheckCommand::class,
            ]);
        }
    }
}
