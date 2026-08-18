<?php

namespace MrTolouei\LaravelAudit;

use Illuminate\Support\ServiceProvider;
use MrTolouei\LaravelAudit\Support\AuditContext;
use MrTolouei\LaravelAudit\Support\CauserResolver;
use MrTolouei\LaravelAudit\Support\ChangeDetector;

class LaravelAuditServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/audit.php',
            'audit'
        );

        $this->app->singleton(AuditContext::class);

        $this->app->singleton(CauserResolver::class);

        $this->app->singleton(ChangeDetector::class);

        $this->app->singleton(AuditService::class);
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/audit.php' => config_path('audit.php'),
        ], 'audit-config');

        $this->publishes([
            __DIR__ . '/../database/migrations/create_audits_table.php.stub'
            => database_path('migrations/' . date('Y_m_d_His') . '_create_audits_table.php'),
        ], 'audit-migrations');

        $this->loadMigrationsFrom(
            __DIR__ . '/../database/migrations'
        );
    }
}