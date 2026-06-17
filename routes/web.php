<?php

use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TeamController as AdminTeamController;
use App\Http\Controllers\Web\BlogController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\GalleryController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\StaticController;
use App\Http\Controllers\Web\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/',          [HomeController::class, 'index'])->name('home');
Route::get('/about',     [HomeController::class, 'about'])->name('about');
Route::get('/contact',   [ContactController::class, 'index'])->name('contact');
Route::post('/contact',  [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/team',      [TeamController::class, 'index'])->name('team');
Route::get('/gallery',   [GalleryController::class, 'index'])->name('gallery');
Route::get('/blog',      [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/services',                          [StaticController::class, 'services'])->name('services');
Route::get('/services/audit-services',           [StaticController::class, 'auditServices'])->name('services.audit');
Route::get('/services/accounting-services',      [StaticController::class, 'accountingServices'])->name('services.accounting');
Route::get('/services/corporate-law',            [StaticController::class, 'corporateLaw'])->name('services.corporate-law');
Route::get('/services/startup-implementation',   [StaticController::class, 'startupServices'])->name('services.startup');
Route::get('/services/merchant-banking',         [StaticController::class, 'merchantBanking'])->name('services.merchant-banking');
Route::get('/services/insurance-advisory',       [StaticController::class, 'insuranceAdvisory'])->name('services.insurance');
Route::get('/services/business-process',         [StaticController::class, 'businessProcess'])->name('services.business-process');
Route::get('/services/it-digitalization',        [StaticController::class, 'itDigitalization'])->name('services.it');
Route::get('/services/esg-advisory',             [StaticController::class, 'esgAdvisory'])->name('services.esg');
Route::get('/services/internal-audit',           [StaticController::class, 'internalAudit'])->name('services.internal-audit');
Route::get('/services/risk-management',          [StaticController::class, 'riskManagement'])->name('services.risk');
Route::get('/services/corporate-governance',     [StaticController::class, 'corporateGovernance'])->name('services.governance');
Route::get('/services/other-compliance',         [StaticController::class, 'otherCompliance'])->name('services.other-compliance');
Route::get('/services/business-valuation',       [StaticController::class, 'businessValuation'])->name('services.valuation');
Route::get('/services/gst-services',             [StaticController::class, 'gstServices'])->name('services.gst');
Route::get('/services/income-tax',               [StaticController::class, 'incomeTax'])->name('services.income-tax');
Route::get('/services/personal-tax',             [StaticController::class, 'personalTax'])->name('services.personal-tax');
Route::get('/services/corporate-tax',            [StaticController::class, 'corporateTax'])->name('services.corporate-tax');
Route::get('/services/rbi-exchange-control',     [StaticController::class, 'rbiExchange'])->name('services.rbi');
Route::get('/services/ma-corporate-structuring', [StaticController::class, 'maStructuring'])->name('services.ma');
Route::get('/clientele', fn() => view('web.clientele'))->name('clientele');

Route::get('/admin/login',  [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout',[AuthController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->middleware('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('blogs',           AdminBlogController::class);
    Route::resource('blog-categories', BlogCategoryController::class);
    Route::resource('team',    AdminTeamController::class);
    Route::resource('gallery', AdminGalleryController::class);
    Route::get('/settings',  [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('/inquiries',              [InquiryController::class, 'index'])->name('inquiries.index');
    Route::get('/inquiries/{inquiry}',    [InquiryController::class, 'show'])->name('inquiries.show');
    Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
    Route::post('/inquiries/mark-read',   [InquiryController::class, 'markAllRead'])->name('inquiries.markAllRead');
});
