<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * The path to the "home" route for your application.
     *
     * @var string
     */
    public const HOME = '/rita/trust/landing';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        Route::pattern('id', '[0-9]+');
        //Roles
        Route::pattern('role', '[0-9]+');
        Route::model('role', \App\Models\Role::class);
        //permissions
        Route::pattern('permission', '[0-9]+');
        Route::model('permission', \App\Models\Permission::class);
        //Users
        Route::pattern('user', '[0-9]+');
        Route::model('user', \App\Models\User::class);

        parent::boot();
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        $this->mapApiRoutes();
        $this->mapWebRoutes();
        $this->mapAdminRoutes();
        $this->mapT11Routes();
        $this->mapT12Routes();
        $this->mapT13Routes();
        $this->mapT14Routes();
        $this->mapT14NotificationDeathRoutes();
        $this->mapT15Routes();
        $this->mapT16Routes();
        $this->mapT17Routes();
        $this->mapConsentLandRoutes();
        $this->mapConsentPropertyRoutes();
        $this->mapSearchRoutes();
        $this->mapObtainCertificationRoutes();
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapWebRoutes()
    {
        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/web.php'));
    }

    /**
     * Define the "t11" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapT11Routes()
    {
        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/t11.php'));
    }

    /**
     * Define the "t12" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapT12Routes()
    {
        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/t12.php'));
    }

    /**
     * Define the "t13" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapT13Routes()
    {
        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/t13.php'));
    }

    /**
     * Define the "t14" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapT14Routes()
    {
        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/t14.php'));
    }

    /**
     * Define the "t14NoficationDeath" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapT14NotificationDeathRoutes()
    {
        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/t14_notification_death.php'));
    }

    /**
     * Define the "t15" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapT15Routes()
    {
        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/t15.php'));
    }

    /**
     * Define the "t16" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapT16Routes()
    {
        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/t16.php'));
    }

    /**
     * Define the "t17" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapT17Routes()
    {
        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/t17.php'));
    }

    protected function mapConsentLandRoutes()
    {

        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/consent_land.php'));
    }

    protected function mapConsentPropertyRoutes()
    {

        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/consent_property.php'));
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapAdminRoutes()
    {
        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/admin.php'));
    }

    protected function mapSearchRoutes()
    {

        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/search.php'));
    }

    protected function mapObtainCertificationRoutes()
    {

        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/obtain_certification.php'));
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/api.php'));
    }
}
