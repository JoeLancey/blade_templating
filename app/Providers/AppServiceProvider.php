<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        View::composer('*', function ($view) {
            $view->with('school', 'ABC University');
        });

        Blade::directive('upper', function ($text) {
            return "<?php echo strtoupper($text); ?>";
        });

        Blade::directive('lower', function ($text) {
            return "<?php echo strtolower($text); ?>";
        });
    }
}