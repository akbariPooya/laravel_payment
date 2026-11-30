<?php

namespace Alireza\Payment;

use Alireza\Payment\Http\PaymentHttpClient;
use Alireza\Payment\Logging\PaymentLogger;
use Illuminate\Support\ServiceProvider;

/**
 * Registers the payment manager, shared services and the log channel.
 */
class PaymentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/payment.php', 'payment');

        $this->app->singleton(PaymentLogger::class, fn() => new PaymentLogger(
            channel   : (string)config('payment.logging.channel', 'payment'),
            level     : (string)config('payment.logging.level', 'debug'),
            enabled   : (bool)config('payment.logging.enabled', true),
            logPayload: (bool)config('payment.logging.log_payload', true),
        ));

        $this->app->singleton(PaymentHttpClient::class, fn($app) => new PaymentHttpClient(
            logger      : $app->make(PaymentLogger::class),
            retry       : (int)config('payment.http.retry', 3),
            retrySleepMs: (int)config('payment.http.retry_sleep_ms', 200),
            timeout     : (int)config('payment.http.timeout', 15),
        ));

        $this->app->singleton('payment', fn($app) => new PaymentManager(
            config: (array)config('payment', []),
            http  : $app->make(PaymentHttpClient::class),
            logger: $app->make(PaymentLogger::class),
        ));

        $this->app->alias('payment', PaymentManager::class);
    }

    public function boot(): void
    {
        $this->registerLoggingChannel();

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/payment.php' => config_path('payment.php'),
            ], 'payment-config');
        }
    }

    /**
     * Ensure a daily `payment` channel exists in the host application.
     *
     * Applications that define their own channel keep full control; this
     * fallback keeps the package usable out of the box.
     */
    private function registerLoggingChannel(): void
    {
        if (!config('payment.logging.enabled', true)) {
            return;
        }

        if (config('logging.channels.payment')) {
            return;
        }

        config()->set('logging.channels.payment', [
            'driver'               => 'daily',
            'path'                 => storage_path('logs/payment.log'),
            'level'                => (string)config('payment.logging.level', 'debug'),
            'days'                 => (int)config('payment.logging.days', 30),
            'replace_placeholders' => true,
        ]);
    }
}
