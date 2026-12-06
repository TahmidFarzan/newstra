<?php
namespace App\Providers;

use App\Services\SiteService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class SettingProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('app', function ($view) {
            $siteService = app(SiteService::class);

            $settingGoogleService = $siteService->settingThemeGoogleService();
            $settingGoogleAd = $siteService->settingThemeGoogleAd();

            $view->with(compact('settingGoogleService','settingGoogleAd'));
        });
    }
}
