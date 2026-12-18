<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes (Clineva Research Laboratories)
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Core Company & Info Pages
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/about-us', [PageController::class, 'about']);

// Services
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/our-services', [PageController::class, 'services']);
Route::get('/services-details/{service?}', [PageController::class, 'serviceDetails'])->name('services.details');
Route::get('/services/{service}', [PageController::class, 'serviceDetails']);

// Careers & Contact
Route::get('/careers', [PageController::class, 'careers'])->name('careers');
Route::get('/career', [PageController::class, 'careers']);
Route::post('/careers/apply', [PageController::class, 'submitApplication'])->name('careers.apply');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');
Route::post('/newsletter/subscribe', [PageController::class, 'newsletterSubscribe'])->name('newsletter.subscribe');

// Blog
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog-standard', [PageController::class, 'blog']);
Route::get('/blog/{slug}', [PageController::class, 'blogDetails'])->name('blog.details');
Route::get('/blog-details/{slug?}', [PageController::class, 'blogDetails']);

// Dynamic Policy Pages
Route::get('/policy/{slug}', [PageController::class, 'policyPage'])->name('policy.show');
Route::get('/privacy-policy', fn() => redirect()->route('policy.show', ['slug' => 'privacy-policy']))->name('privacy.policy');
Route::get('/terms-and-conditions', fn() => redirect()->route('policy.show', ['slug' => 'terms-conditions']))->name('terms.conditions');
Route::get('/terms', fn() => redirect()->route('policy.show', ['slug' => 'terms-conditions']));
Route::get('/cookie-policy', fn() => redirect()->route('policy.show', ['slug' => 'cookie-policy']));

// Dynamic XML Sitemap
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');

// Admin Authentication & Console
Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Guest / Login
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    // Protected Admin Routes
    Route::middleware('admin')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index']);

        // Blog Posts & Categories Management
        Route::resource('blogs', \App\Http\Controllers\Admin\BlogPostController::class)->except(['show']);
        Route::post('blogs/{blog}/toggle', [\App\Http\Controllers\Admin\BlogPostController::class, 'toggleStatus'])->name('blogs.toggle');
        Route::post('blogs/{blog}/featured', [\App\Http\Controllers\Admin\BlogPostController::class, 'toggleFeatured'])->name('blogs.featured');
        Route::resource('blog-categories', \App\Http\Controllers\Admin\BlogCategoryController::class)->except(['show', 'create', 'edit']);

        // Media Library & Asset Manager
        Route::get('media', [\App\Http\Controllers\Admin\MediaController::class, 'index'])->name('media.index');
        Route::post('media/upload', [\App\Http\Controllers\Admin\MediaController::class, 'upload'])->name('media.upload');
        Route::delete('media', [\App\Http\Controllers\Admin\MediaController::class, 'destroy'])->name('media.destroy');

        // Job Postings Management
        Route::resource('jobs', \App\Http\Controllers\Admin\JobPostingController::class)->except(['show']);
        Route::post('jobs/{job}/toggle', [\App\Http\Controllers\Admin\JobPostingController::class, 'toggle'])->name('jobs.toggle');

        // Job Applications Management
        Route::get('applications', [\App\Http\Controllers\Admin\JobApplicationController::class, 'index'])->name('applications.index');
        Route::get('applications/{application}', [\App\Http\Controllers\Admin\JobApplicationController::class, 'show'])->name('applications.show');
        Route::get('applications/{application}/resume', [\App\Http\Controllers\Admin\JobApplicationController::class, 'resume'])->name('applications.resume');
        Route::post('applications/{application}/status', [\App\Http\Controllers\Admin\JobApplicationController::class, 'updateStatus'])->name('applications.status');
        Route::delete('applications/{application}', [\App\Http\Controllers\Admin\JobApplicationController::class, 'destroy'])->name('applications.destroy');

        // Contact Inquiries Management
        Route::get('inquiries', [\App\Http\Controllers\Admin\ContactInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('inquiries/{inquiry}', [\App\Http\Controllers\Admin\ContactInquiryController::class, 'show'])->name('inquiries.show');
        Route::post('inquiries/{inquiry}/status', [\App\Http\Controllers\Admin\ContactInquiryController::class, 'updateStatus'])->name('inquiries.status');
        Route::delete('inquiries/{inquiry}', [\App\Http\Controllers\Admin\ContactInquiryController::class, 'destroy'])->name('inquiries.destroy');

        // Newsletter Subscribers Management
        Route::get('subscribers', [\App\Http\Controllers\Admin\SubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('subscribers/export', [\App\Http\Controllers\Admin\SubscriberController::class, 'exportCsv'])->name('subscribers.export');
        Route::delete('subscribers/{subscriber}', [\App\Http\Controllers\Admin\SubscriberController::class, 'destroy'])->name('subscribers.destroy');

        // Dynamic Policy Pages Management
        Route::resource('policy-pages', \App\Http\Controllers\Admin\PolicyPageController::class)->except(['show']);
        Route::post('policy-pages/{policy_page}/toggle', [\App\Http\Controllers\Admin\PolicyPageController::class, 'toggle'])->name('policy-pages.toggle');

        // Homepage Team Members Management
        Route::resource('team', \App\Http\Controllers\Admin\TeamMemberController::class)->except(['show']);
        Route::post('team/{team}/toggle', [\App\Http\Controllers\Admin\TeamMemberController::class, 'toggle'])->name('team.toggle');

        // Homepage Testimonials Management
        Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class)->except(['show']);
        Route::post('testimonials/{testimonial}/toggle', [\App\Http\Controllers\Admin\TestimonialController::class, 'toggle'])->name('testimonials.toggle');

        // Dynamic Page SEO Management
        Route::get('seo', [\App\Http\Controllers\Admin\SeoController::class, 'index'])->name('seo.index');
        Route::post('seo', [\App\Http\Controllers\Admin\SeoController::class, 'update'])->name('seo.update');

        // General Website Settings
        Route::get('settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

        Route::match(['get', 'post'], '/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});

// Legacy / Shortcut Auth Redirection
Route::redirect('/login', '/admin/login')->name('login');
