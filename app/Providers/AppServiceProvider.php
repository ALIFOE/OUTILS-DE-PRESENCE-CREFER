<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Helpers\LayoutHelper;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Register Blade directives for role-based layout
        Blade::directive('roleLayout', function () {
            return "<?php echo LayoutHelper::getLayout(); ?>";
        });

        Blade::directive('isAdmin', function () {
            return "<?php if(LayoutHelper::isAdmin()): ?>";
        });

        Blade::directive('isTeacher', function () {
            return "<?php if(LayoutHelper::isTeacher()): ?>";
        });

        Blade::directive('isStudent', function () {
            return "<?php if(LayoutHelper::isStudent()): ?>";
        });

        Blade::directive('endRole', function () {
            return "<?php endif; ?>";
        });
    }
}
