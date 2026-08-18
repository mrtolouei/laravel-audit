<?php

namespace MrTolouei\LaravelAudit\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use MrTolouei\LaravelAudit\LaravelAuditServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LaravelAuditServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('audit.events', [
            'created',
            'updated',
            'deleted',
            'restored',
        ]);

        $app['config']->set('audit.causer.guard', null);
    }
}