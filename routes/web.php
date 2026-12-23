<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DriverController as AdminDriverController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\ShipmentController as AdminShipmentController;
use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

// Core Pages
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/shippers', 'shippers')->name('shippers');
    Route::get('/suppliers', 'suppliers')->name('suppliers');
    Route::get('/careers', 'careers')->name('careers');
    Route::get('/resources', 'resources')->name('resources');
    Route::get('/shipping-request', 'shippingRequest')->name('shipping-request');
    Route::get('/contact-us', 'contactUs')->name('contact-us');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/eta-calculator', 'etaCalculator')->name('eta-calculator');
    Route::get('/universal-logistics-services-privacy-policy', 'privacyPolicy')->name('privacy-policy');
    Route::get('/sms-terms-and-conditions', 'smsTerms')->name('sms-terms');
    Route::get('/uls-relationship-with-autocar', 'caseStudyAutocar')->name('case-study.autocar');
    Route::get('/uls-relationship-with-gm', 'caseStudyGm')->name('case-study.gm');
});

// Public Shipment Tracking, Document Centre (Privacy-Scoped), Delivery Confirmation & Printable Receipt
Route::controller(TrackingController::class)->group(function () {
    Route::get('/track-your-shipment', 'index')->name('track-shipment');
    Route::post('/track-your-shipment/lookup', 'lookup')->name('track.lookup');
    Route::get('/track-your-shipment/{trackingNumber}/receipt', 'receipt')->name('track.receipt');
    Route::get('/track-your-shipment/{trackingNumber}/documents/{document}/download', 'downloadDocument')
        ->name('track.document.download');
    Route::post('/track-your-shipment/{trackingNumber}/confirm-delivery', 'confirmDelivery')
        ->name('track.confirm-delivery');
});

// Admin Authentication & Dashboard
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Shipments CRUD, Status Updates, Checkpoints, Documents & Receipt Printing
        Route::resource('shipments', AdminShipmentController::class);
        Route::post('/shipments/{shipment}/status', [AdminShipmentController::class, 'updateStatus'])
            ->name('shipments.status');
        Route::post('/shipments/{shipment}/resend-email', [AdminShipmentController::class, 'resendEmail'])
            ->name('shipments.resend-email');
        Route::patch('/shipments/{shipment}/map-visibility', [AdminShipmentController::class, 'toggleMapLocations'])
            ->name('shipments.map-visibility');
        Route::post('/shipments/{shipment}/documents', [AdminShipmentController::class, 'storeDocument'])
            ->name('shipments.documents.store');
        Route::delete('/shipments/{shipment}/documents/{document}', [AdminShipmentController::class, 'destroyDocument'])
            ->name('shipments.documents.destroy');
        Route::get('/shipments/{shipment}/receipt', [AdminShipmentController::class, 'receipt'])
            ->name('shipments.receipt');

        // Vehicle Fleet Management
        Route::resource('vehicles', AdminVehicleController::class)->except(['show']);

        // Driver Management
        Route::resource('drivers', AdminDriverController::class)->except(['show']);

        // Client Reviews CRUD & Approval
        Route::resource('reviews', AdminReviewController::class)->except(['show']);
        Route::patch('/reviews/{review}/status', [AdminReviewController::class, 'updateStatus'])
            ->name('reviews.status');
    });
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
