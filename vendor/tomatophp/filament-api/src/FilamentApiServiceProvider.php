<?php

namespace TomatoPHP\FilamentApi;

use Filament\Facades\Filament;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\ServiceProvider;
use TomatoPHP\FilamentApi\Facades\FilamentAPI;
use TomatoPHP\FilamentApi\Services\FilamentAPIServices;


class FilamentApiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //Register Config file
        $this->mergeConfigFrom(__DIR__.'/../config/filament-api.php', 'filament-api');

        //Publish Config
        $this->publishes([
           __DIR__.'/../config/filament-api.php' => config_path('filament-api.php'),
        ], 'filament-api-config');

        $this->app->bind('filament-api', function(){
            return new FilamentAPIServices();
        });
    }

    public function boot(): void
    {
        // Check if API is enabled
        if (!config('filament-api.enabled', true)) {
            return;
        }

        // Skip if we're in console mode or Filament is not ready
        if ($this->app->runningInConsole()) {
            return;
        }

        try {
            // Check if Filament has a current panel before trying to get resources
            if (!Filament::getCurrentPanel()) {
                return;
            }

            $resources = Filament::getResources();
            $routes = [];
            foreach ($resources as $resource){
                $pages = app($resource)->getPages();
                foreach ($pages as $page){
                    $page = app($page->getPage());
                    if(get_class_methods($page) && in_array('TomatoPHP\FilamentApi\Traits\InteractWithAPI', class_uses($page))){
                        $routes[] = $page::registerAPIRoutes();
                    }
                }
            }

            FilamentAPI::routes($routes);

            //Register Routes
            $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        } catch (\Exception $e) {
            // Skip if Filament is not ready
            return;
        }
    }
}
