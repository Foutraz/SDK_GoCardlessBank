<?php

namespace Foutraz\GoCardlessBank\Providers;

use Foutraz\GoCardlessBank\GoCardlessManager;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class GoCardlessBankServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            dirname(__DIR__, 2).'/config/gocardless-bank.php',
            'gocardless-bank'
        );

        $this->app->singleton(GoCardlessManager::class, function ($app) {
            $config = $app['config']['gocardless-bank'];

            if (blank($config['endpoint'])) {
                throw new RuntimeException('No GoCardless Bank API endpoint was provided.');
            }

            return new GoCardlessManager(
                $config['endpoint'],
                (string) ($config['secret_id'] ?? ''),
                (string) ($config['secret_key'] ?? ''),
                (string) ($config['redirect_uri'] ?? ''),
            );
        });

        $this->app->alias(GoCardlessManager::class, 'gocardless-bank');
    }

    public function boot(): void
    {
        $this->publishes([
            dirname(__DIR__, 2).'/config/gocardless-bank.php' =>
                $this->app->configPath('gocardless-bank.php'),
        ], 'gocardless-bank-config');
    }
}
