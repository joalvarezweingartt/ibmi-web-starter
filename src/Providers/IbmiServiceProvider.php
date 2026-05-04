<?php
declare(strict_types=1);

namespace Neuraldev\Ibmi\Providers;

use Illuminate\Support\ServiceProvider;
use Neuraldev\Ibmi\Connectors\Db2Connector;
use Neuraldev\Ibmi\Bridge\XmlServiceWrapper;

class IbmiServiceProvider extends ServiceProvider {
    public function register(): void {
        $this->app->singleton(Db2Connector::class, function ($app) {
            return new Db2Connector(
                config('ibmi.db2.dsn'),
                config('ibmi.db2.username'),
                config('ibmi.db2.password')
            );
        });
        
        $this->app->singleton(XmlServiceWrapper::class, function ($app) {
            return new XmlServiceWrapper(
                config('ibmi.xmlservice.host'),
                config('ibmi.xmlservice.user'),
                config('ibmi.xmlservice.password')
            );
        });
    }
    
    public function boot(): void {
        $this->publishes([
            __DIR__ . '/../../config/ibmi.php' => config_path('ibmi.php'),
        ], 'ibmi-config');
    }
}
