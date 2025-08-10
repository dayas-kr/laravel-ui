<?php

namespace YourVendor\LaravelUi;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class UiServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/ui.php', 'ui'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Load views with 'ui' namespace
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'ui');
        
        // Publish Blade views
        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/ui'),
        ], 'ui-views');

        // Publish JavaScript files
        $this->publishes([
            __DIR__.'/../resources/js' => resource_path('js'),
        ], 'ui-js');

        // Publish CSS files
        $this->publishes([
            __DIR__.'/../resources/css' => resource_path('css'),
        ], 'ui-css');

        // Publish config
        $this->publishes([
            __DIR__.'/../config/ui.php' => config_path('ui.php'),
        ], 'ui-config');

        // Register anonymous Blade components with 'ui' prefix
        $this->registerBladeComponents();
    }

    /**
     * Register anonymous Blade components with the 'ui' prefix.
     */
    protected function registerBladeComponents(): void
    {
        // Register anonymous components (no PHP classes needed)
        Blade::anonymousComponentNamespace('ui::components', 'ui');
        
        // This allows usage like: <x-ui::button>, <x-ui::switch>, etc.
        // Or you can register individual components:
        // Blade::component('ui.button', 'ui::components.button');
        // Blade::component('ui.switch', 'ui::components.switch');
    }
}
