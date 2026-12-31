<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{

    protected $namespace = 'App\Http\Controllers';

    public function boot()
    {
        parent::boot();
    }


    public function map()
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();
    }

    protected function mapWebRoutes()
    {
        // WEB
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/web.php'));

        // TEST
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/test.php'));


        // WP
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/wp.php'));


        // PPAT
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/ppat.php'));


        // REFF
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/reff.php'));

        // WP
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/petugas.php'));
    }


    protected function mapApiRoutes()
    {
        // API V2
        Route::prefix('api/v2')
            ->middleware('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/apiv2.php'));

        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/api.php'));

        // API V2
        Route::prefix('api/v2')
            ->middleware('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/jktrewards.php'));
            
        Route::prefix('api/v2')
            ->middleware('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/sidata.php'));
    }
}
