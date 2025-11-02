<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Project;
use App\Models\Section;
use App\Models\Service;
use App\Models\Setting;
use App\Models\SiteAddress;
use App\Services\Dashboard\ImagesService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
// Cache completely disabled - all queries are direct
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Force HTTPS in production
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Prevent lazy loading in non-production environments
        Model::preventLazyLoading(! $this->app->environment('production'));

        // Custom Blade directive to check if SEO handler is set and valid
        Blade::if('seo', function ($seoHandler) {
            return isset($seoHandler) && is_object($seoHandler) &&
                method_exists($seoHandler, 'renderMetaTags') &&
                method_exists($seoHandler, 'renderSchema');
        });

        // Load settings without cache - direct queries for real-time data
        // Note: Settings with 'all' lang are language-independent
        if (Schema::hasTable('settings')) {
            $settings = Setting::where('lang', 'all')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->key => $item->value];
                })->toArray();

            Config::set('settings', $settings);
        }

        // Load site addresses without cache
        if (Schema::hasTable('site_addresses')) {
            $site_addresses = SiteAddress::active()->first();
            $main_address = SiteAddress::active()->type('head_office')->first();

            View::share('site_addresses', $site_addresses);
            View::share('main_address', $main_address);
        }

        // Load services without cache
        if (Schema::hasTable('services')) {

            $headerServices = Service::header()->active()->take(4)->get();
          
            View::share('headerServices', $headerServices);

            $footerServices = Service::footer()->active()->take(4)->get();
            View::share('footerServices', $footerServices);
        }

       
        if (Schema::hasTable('projects')) {
            $headerProjects = Project::with('children')->parent()->active()->header()->take(4)->get();
            View::share('headerProjects', $headerProjects);

            $footerProjects = Project::with('children')->parent()->active()->footer()->take(4)->get();
            View::share('footerProjects', $footerProjects);
        }

        if (Schema::hasTable('sections')) {

            $banner = Section::where('key', 'banner')->first();
            $newsletters_section = Section::where('key', 'newsletters_section')->first();

            View::share('banner', $banner);
            View::share('newsletters_section', $newsletters_section);
        }

        if (Schema::hasTable('pages')) {
            $pages =  Page::active()->get();
            View::share('pages', $pages);
        }

        $fullPhone = config('settings.phone'); // e.g. +201061560915
        $phone = preg_replace('/^\+2/', '', $fullPhone);
        View::share('fullPhone', $fullPhone);
        View::share('phone', $phone);
    }
}
