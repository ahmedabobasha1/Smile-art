<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;
use App\View\Composers\SeoComposer;
use App\View\Composers\MenuComposer;
use App\View\Composers\FooterMenuComposer;
use App\Models\Phone;
use App\Models\Menu;
use App\Models\Setting;
use App\Models\SiteAddress;
use App\Models\Section;
use App\Models\Service;
use App\Models\Project;
use App\Models\Product;
use App\Models\Blog;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Illuminate\Support\Facades\Route;

class ViewComposerServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Load language-specific data and menus after middleware sets locale
        View::composer('*', function ($view) {
            $lang = app()->getLocale();
            
            // Load language-specific configurations
            if (Schema::hasTable('settings')) {
                $configrations = Setting::where('lang', $lang)
                    ->get()
                    ->mapWithKeys(function ($item) {
                        return [$item->key => $item->value];
                    })->toArray();
                
                Config::set('configrations', $configrations);
            }
            
            // Load menus
            if (Schema::hasTable('menus')) {
                $menus = Menu::active()->orderBy('order', 'asc')->get();
                $view->with('menus', $menus);
            }
        });
    
        View::composer(['components.website.partials._header', 'components.website.partials._navbar'], function ($view) {
          
            // Language switcher logic
            $currentLocale = app()->getLocale();
            $altLangLink = null;
            $route = Route::current();
            $routeParameters = $route ? $route->parameters() : [];
            $targetLang = $currentLocale === 'ar' ? 'en' : 'ar';
            $currentPath = $route ? $route->uri() : '';

            if ($route) {
                $slug = null;
                $model = null;
                $targetPath = null;

                // تحديد المعلمة والنموذج المناسب
                if (str_contains($currentPath, 'services')) {
                    $slug = $routeParameters['slug'] ?? null;
                    $model = Service::class;
                    $targetPath = 'services';
                } elseif (str_contains($currentPath, 'projects')) {
                    $item = $routeParameters['project'] ?? null;
                    if ($item instanceof Project) {
                        $slug = $item->{'slug_' . $currentLocale};
                    } else {
                        $slug = $item;
                    }
                    $model = Project::class;
                    $targetPath = 'projects';
                } elseif (str_contains($currentPath, 'products')) {
                    $item = $routeParameters['product'] ?? null;
                    if ($item instanceof Product) {
                        $slug = $item->{'slug_' . $currentLocale};
                    } else {
                        $slug = $item;
                    }
                    $model = Product::class;
                    $targetPath = 'products';
                } elseif (str_contains($currentPath, 'blogs')) {
                    $slug = $routeParameters['slug'] ?? null;
                    $model = Blog::class;
                    $targetPath = 'blogs';
                }

                // البحث عن العنصر وإنشاء الرابط
                if ($slug && $model && $targetPath) {
                    $item = $model::where('slug_' . $currentLocale, $slug)->first();
                    if ($item) {
                        $targetSlug = $item->{'slug_' . $targetLang};
                        if ($targetSlug) {
                            $altLangLink = LaravelLocalization::getLocalizedURL(
                                $targetLang,
                                $targetPath . '/' . $targetSlug
                            );
                        }
                    }
                }
            }

            if (!$altLangLink) {
                $altLangLink = LaravelLocalization::getLocalizedURL($targetLang);
            }

            
            $view->with('altLangLink', $altLangLink);
        });
       
    }


    public function register(): void
    {
        //
    }
}