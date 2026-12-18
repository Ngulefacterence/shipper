<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

// Core Pages
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/shippers', 'shippers')->name('shippers');
    Route::get('/suppliers', 'suppliers')->name('suppliers');
    Route::get('/careers', 'careers')->name('careers');
    Route::get('/resources', 'resources')->name('resources');
    Route::get('/track-your-shipment', 'trackShipment')->name('track-shipment');
    Route::get('/shipping-request', 'shippingRequest')->name('shipping-request');
    Route::get('/contact-us', 'contactUs')->name('contact-us');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/eta-calculator', 'etaCalculator')->name('eta-calculator');
    Route::get('/universal-logistics-services-privacy-policy', 'privacyPolicy')->name('privacy-policy');
    Route::get('/sms-terms-and-conditions', 'smsTerms')->name('sms-terms');
    Route::get('/uls-relationship-with-autocar', 'caseStudyAutocar')->name('case-study.autocar');
    Route::get('/uls-relationship-with-gm', 'caseStudyGm')->name('case-study.gm');
});

// Services
Route::controller(ServiceController::class)->group(function () {
    Route::get('/services', 'index')->name('services.index');
    Route::get('/dedicated-contract-carriage', 'dedicatedContractCarriage')->name('services.dedicated');
    Route::get('/carrier-service-consulting', 'carrierServiceConsulting')->name('services.consulting');
    Route::get('/expedites', 'expedites')->name('services.expedites');
});

// Team
Route::prefix('team')->controller(TeamController::class)->group(function () {
    Route::get('/', 'index')->name('team.index');
    Route::get('/{member}', 'show')->name('team.show');
});

// Blogs & Archives
Route::controller(BlogController::class)->group(function () {
    Route::get('/blogs', 'index')->name('blogs.index');
    Route::get('/blogs/{page}', 'index')->whereNumber('page')->name('blogs.page');
    Route::get('/category/{slug}', 'category')->name('blogs.category');
    Route::get('/category/{slug}/page/{page}', 'category')->whereNumber('page')->name('blogs.category.page');
    Route::get('/author/{author}', 'author')->name('blogs.author');
    Route::get('/author/{author}/page/{page}', 'author')->whereNumber('page')->name('blogs.author.page');
    Route::get('/{slug}', 'show')
        ->where('slug', '[a-z0-9-]+')
        ->name('blogs.show');
});
