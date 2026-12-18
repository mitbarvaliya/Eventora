<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AvailabilityBlockController as AdminAvailabilityBlockController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\HomeVideoController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\PermissionController as AdminPermissionController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SliderController as AdminSliderController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VendorController as AdminVendorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ClientPortalController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event:slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/availability', [AvailabilityController::class, 'index'])->name('availability.index');
Route::post('/availability/check', [AvailabilityController::class, 'check'])->name('availability.check');
Route::get('/book', [BookingController::class, 'create'])->name('booking.create');
Route::post('/book', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/{booking}/confirmation', [BookingController::class, 'confirmation'])->name('booking.confirmation');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::post('/chat', [ChatController::class, 'ask'])->name('chat.ask');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');

Route::get('/portal/{booking}', [ClientPortalController::class, 'show'])->name('portal.show');
Route::post('/portal/{booking}/message', [ClientPortalController::class, 'message'])->name('portal.message');
Route::post('/portal/{booking}/document', [ClientPortalController::class, 'document'])->name('portal.document');
Route::post('/portal/{booking}/approval/{approval}', [ClientPortalController::class, 'approval'])->name('portal.approval');
Route::post('/portal/{booking}/photos/{photo}/approve', [ClientPortalController::class, 'approvePhoto'])->name('portal.photo.approve');
Route::get('/portal/{booking}/calendar.ics', [ClientPortalController::class, 'calendar'])->name('portal.calendar');
Route::get('/portal/{booking}/google-calendar', [ClientPortalController::class, 'googleCalendar'])->name('portal.google');
Route::get('/portal/{booking}/outlook-calendar', [ClientPortalController::class, 'outlookCalendar'])->name('portal.outlook');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [AuthController::class, 'updatePassword'])->name('password.update');

    Route::middleware('permission:categories.manage')->group(function () {
        Route::resource('categories', AdminCategoryController::class)->parameters(['categories' => 'item']);
    });

    Route::middleware('permission:events.manage')->group(function () {
        Route::resource('events', AdminEventController::class)->parameters(['events' => 'item']);
    });

    Route::middleware('permission:gallery.manage')->group(function () {
        Route::get('gallery', [AdminGalleryController::class, 'index'])->name('gallery.index');
        Route::get('gallery/{event}', [AdminGalleryController::class, 'manage'])->name('gallery.manage');
        Route::post('gallery/{event}', [AdminGalleryController::class, 'store'])->name('gallery.store');
        Route::put('gallery/{event}/captions', [AdminGalleryController::class, 'updateCaptions'])->name('gallery.captions');
        Route::delete('gallery/{event}/{photo}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');
    });

    Route::middleware('permission:bookings.manage')->group(function () {
        Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('bookings/calendar', [AdminBookingController::class, 'calendar'])->name('bookings.calendar');
        Route::get('bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::get('bookings/{booking}/edit', [AdminBookingController::class, 'edit'])->name('bookings.edit');
        Route::put('bookings/{booking}', [AdminBookingController::class, 'update'])->name('bookings.update');
        Route::post('bookings/{booking}/tasks', [AdminBookingController::class, 'addTask'])->name('bookings.tasks.store');
        Route::patch('bookings/{booking}/tasks/{task}', [AdminBookingController::class, 'toggleTask'])->name('bookings.tasks.toggle');
        Route::post('bookings/{booking}/vendors', [AdminBookingController::class, 'assignVendor'])->name('bookings.vendors.store');
        Route::delete('bookings/{booking}/vendors/{assignment}', [AdminBookingController::class, 'removeAssignment'])->name('bookings.vendors.destroy');
        Route::post('bookings/{booking}/message', [AdminBookingController::class, 'sendMessage'])->name('bookings.messages.store');
        Route::post('bookings/{booking}/approvals/{approval}', [AdminBookingController::class, 'decideApproval'])->name('bookings.approvals.decide');
        Route::resource('availability-blocks', AdminAvailabilityBlockController::class)->parameters(['availability-blocks' => 'item']);
    });

    Route::middleware('permission:vendors.manage')->group(function () {
        Route::resource('vendors', AdminVendorController::class)->parameters(['vendors' => 'item']);
    });

    Route::middleware('permission:reviews.manage')->group(function () {
        Route::resource('reviews', AdminReviewController::class)->parameters(['reviews' => 'item']);
    });

    Route::middleware('permission:blog.manage')->group(function () {
        Route::resource('posts', AdminPostController::class)->parameters(['posts' => 'item']);
    });

    Route::middleware('permission:inquiries.view,inquiries.manage')->group(function () {
        Route::resource('inquiries', AdminInquiryController::class)->parameters(['inquiries' => 'item']);
    });

    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index')->middleware('permission:settings.manage');
    Route::get('analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export')->middleware('permission:settings.manage');

    Route::middleware('permission:testimonials.manage')->group(function () {
        Route::resource('testimonials', AdminTestimonialController::class)->parameters(['testimonials' => 'item']);
    });

    Route::middleware('permission:sliders.manage')->group(function () {
        Route::resource('sliders', AdminSliderController::class)->parameters(['sliders' => 'item']);
    });

    Route::middleware('permission:packages.manage')->group(function () {
        Route::resource('packages', AdminPackageController::class)->parameters(['packages' => 'item']);
    });

    Route::middleware('permission:faqs.manage')->group(function () {
        Route::resource('faqs', AdminFaqController::class)->parameters(['faqs' => 'item']);
    });

    Route::middleware('permission:settings.manage')->group(function () {
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('home-video', [HomeVideoController::class, 'index'])->name('home-video.index');
        Route::put('home-video', [HomeVideoController::class, 'update'])->name('home-video.update');
        Route::resource('notifications', AdminNotificationController::class)->parameters(['notifications' => 'item']);
    });

    Route::middleware('permission:users.manage')->group(function () {
        Route::resource('users', AdminUserController::class)->parameters(['users' => 'item']);
    });

    Route::middleware('permission:roles.manage')->group(function () {
        Route::resource('roles', AdminRoleController::class)->parameters(['roles' => 'item']);
    });

    Route::middleware('permission:permissions.manage')->group(function () {
        Route::resource('permissions', AdminPermissionController::class)->parameters(['permissions' => 'item']);
    });
});
