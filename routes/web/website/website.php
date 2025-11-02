<?php

use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\WebsiteController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::middleware(['redirects', 'secure.headers'])->name('website.')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('about-us', [WebsiteController::class, 'about'])->name('about-us');
    Route::get('teams', [WebsiteController::class, 'teams'])->name('teams');
    Route::get('teams/{team}', [WebsiteController::class, 'teamDetails'])->name('teamDetails');
    Route::get('products', [WebsiteController::class, 'products'])->name('products');
    Route::get('products/{product}', [WebsiteController::class, 'productDetails'])->name('productDetails');
    Route::get('blogs', [WebsiteController::class, 'blogs'])->name('blogs');
    Route::get('blogs/{blog}', [WebsiteController::class, 'blogDetails'])->name('blogDetails');
    Route::get('contact-us', [WebsiteController::class, 'showContactUs'])->name('contact-us');
    Route::post('save-contact-us', [WebsiteController::class, 'saveContactUs'])->name('saveConatct')->middleware('throttle:2');
    Route::get('gallery', [WebsiteController::class, 'gallery'])->name('gallery');


    Route::get('services', [WebsiteController::class, 'services'])->name('services');
    Route::get('services/{service}', [WebsiteController::class, 'serviceDetails'])->name('serviceDetails');


    Route::get('categories', [WebsiteController::class, 'categories'])->name('categories');
    Route::get('categories/{category}', [WebsiteController::class, 'categoryDetails'])->name('categoryDetails');
    Route::get('projects', [WebsiteController::class, 'projects'])->name('projects');
    Route::get('projects/{project}', [WebsiteController::class, 'projectDetails'])->name('projectDetails');

    Route::post('save-application', [WebsiteController::class, 'saveApplication'])->name('saveApplication');
    Route::get('partners', [WebsiteController::class, 'partners'])->name('partners');
    Route::get('pages/{page}', [WebsiteController::class, 'pageDetails'])->name('pageDetails');
    Route::post('subscribe', [WebsiteController::class, 'saveSubscribe'])->name('subscribe');
    Route::get('sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'generate'])->name('sitemap');
});
