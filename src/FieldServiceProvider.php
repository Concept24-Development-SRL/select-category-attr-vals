<?php

namespace Concept24\SelectCategoryAttrVals;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Nova\Events\ServingNova;
use Laravel\Nova\Nova;

class FieldServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        Nova::serving(function (ServingNova $event) {
            Nova::script('select-category-attr-vals', __DIR__.'/../dist/js/field.js');
            Nova::style('select-category-attr-vals', __DIR__.'/../dist/css/field.css');
        });
        // Routes
        $this->app->booted(function () {
            $this->routes();
        });
    }

    protected function routes()
    {
        if ($this->app->routesAreCached()) {
            return;
        }

        Route::middleware(['nova:api'])
            ->namespace('Concept24\SelectCategoryAttrVals\Http\Controllers')
            ->prefix('concept24/select-category-attr-vals')
            ->group(__DIR__.'/routes/api.php');
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
