<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $siteName = \App\Models\Setting::get('site_name', 'Queue Management System');
            $siteLogo = \App\Models\Setting::get('site_logo');
            $displayVideo = \App\Models\Setting::get('display_video');
            $displayTicker = \App\Models\Setting::get('display_ticker', 'Welcome to our facility! Please wait for your number to be called.');
            $kioskBackground = \App\Models\Setting::get('kiosk_background');
            
            $view->with('siteName', $siteName);
            $view->with('siteLogo', $siteLogo);
            $view->with('displayVideo', $displayVideo);
            $view->with('displayTicker', $displayTicker);
            $view->with('kioskBackground', $kioskBackground);
        });
    }
}
