<?php

use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ContributionController;
use App\Http\Controllers\CampaignUpdateController;
use App\Http\Controllers\Auth\OrgRegisterController;
use App\Http\Controllers\DiscoveryController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FavoriteCampaignController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\OrganizationVerificationController;
use App\Http\Controllers\UserModerationController;
use App\Http\Controllers\FavoriteOrganizationController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\UserMiddleware;

// Home
//Route::view('/', 'pages.index')->name('index');
Route::get('/', [HomeController::class, 'index'])->name('index');

Route::get('/discovery/{id}', [DiscoveryController::class, 'index']);

Route::get('/about-us', function(){
    return view('pages.about-us');
});

Route::get('/contact-us', function(){
    return view('pages.contact-us');
});

Route::get('/faq', function(){
    return view('pages.faq');
});

Route::get('/main-features', function(){
    return view('pages.main-features');
});

// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
});

// Authentication with Google
Route::controller(GoogleController::class)->group(function () {
    Route::get('auth/google', 'redirect')->name('google-auth');
    Route::get('auth/google/call-back', 'callbackGoogle')->name('google-call-back');
});


Route::controller(LogoutController::class)->group(function () {
    Route::get('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register')->name('register.post');
});

Route::controller(OrgRegisterController::class)->group(function () {
    Route::get('/register/organization', 'showRegistrationForm')->name('register.org');
    Route::post('/register/organization', 'register')->name('register.org.post');
});


//Search
Route::controller(CampaignController::class)->group(function () {
    Route::get('/api/campaigns', 'index');
});

Route::controller(OrganizationController::class)->group(function () {
    Route::get('/api/organizations', 'index');
});

//Admin
Route::view('/admin', 'pages.admin')->middleware(AdminMiddleware::class)->name('admin.dashboard');

Route::middleware(AdminMiddleware::class)->controller(UserController::class)->group(function () {
    Route::get('/admin/users', 'index');
});

Route::middleware(AdminMiddleware::class)->group(function () {
    Route::get('/admin/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/admin/reports/{id}/resolve', [ReportController::class, 'resolve'])->name('reports.resolve');
});

Route::middleware(AdminMiddleware::class)->group(function() {
    Route::get('/admin/organizations', [OrganizationVerificationController::class, 'index'])->name('unverified-organizations.index');
    Route::post('/admin/organizations/{id}', [OrganizationVerificationController::class, 'verify'])->name('unverified-organizations.verify');
});

Route::middleware(AdminMiddleware::class)->group(function() {
    Route::post('/admin/users/{id}/ban', [UserModerationController::class, 'ban'])->name('user-moderation.ban');
    Route::post('/admin/users/{id}/unban', [UserModerationController::class, 'unban'])->name('user-moderation.unban');
});

//Profile
Route::controller(UserController::class)->group(function (){
    Route::get('/users/{id}', 'show')->name('users.show');
    Route::delete('/users/{id}', 'destroy')->name('profile.destroy');
});

//Organization Profile
Route::controller(OrganizationController::class)->group(function (){
    Route::get('/organizations/{id}', 'show')->name('organizations.show');
    Route::get('/api/organizations/{id}/campaigns', 'campaigns');
    Route::get('/organizations/{id}/edit', 'edit')->name('organizations.edit');
    Route::put('/organizations/{id}', 'update')->name('organizations.update');
    Route::get('/organizations/{id}/dashboard', 'dashboard')->name('organizations.dashboard');
    Route::delete('/organizations/{id}', 'delete')->name('organizations.delete');
});


//Edit Profile
Route::middleware('auth')->controller(UserController::class)->group(function (){
    Route::get('/users/{id}/edit', 'edit')->name('profile.edit');
    Route::put('/users/{id}', 'update')->name('profile.update');
});

// Create Campaign
Route::middleware('auth')->group(function () {
    Route::get('/campaigns/create', [CampaignController::class, 'create'])->name('campaigns.create');
    Route::post('/campaigns', [CampaignController::class, 'store'])->name('campaigns.store');
});

// View Campaign Details
Route::get('/campaigns/{id}', [CampaignController::class, 'show'])->name('campaigns.show');


//Contribute to Campaign
Route::middleware('auth')->controller(ContributionController::class)->group( function () {
    Route::get('/campaigns/{id}/contributions', 'showContributions')->name('campaigns.contributions');
    Route::get('/api/organizations/{id}/contributions', 'indexByOrganization');

    Route::get('/campaigns/{id}/contributions/create', 'showToCampaign')->name('campaign.donate');
    Route::post('/campaigns/{id}/contributions', 'storeCampaignContribution')->name('campaign.donate.post');
});

// Edit and Delete Campaign
Route::middleware(['auth'])->group(function () {
    Route::get('/campaigns/{id}/edit', [CampaignController::class, 'edit'])->name('campaigns.edit');
    Route::put('/campaigns/{id}', [CampaignController::class, 'update'])->name('campaigns.update');
    Route::delete('/campaigns/{id}', [CampaignController::class, 'delete'])->name('campaigns.delete');
});

// Add and remove Campaign Updates
Route::middleware(['auth'])->group(function () {
    Route::get('/campaigns/{id}/updates/create', [CampaignUpdateController::class, 'create'])->name('campaign-updates.create');
    Route::post('/campaigns/{id}/updates', [CampaignUpdateController::class, 'store'])->name('campaign-updates.store');
    Route::delete('/updates/{id}', [CampaignUpdateController::class, 'destroy'])->name('campaign-updates.delete');
});

// Favorite and unfavorite campaigns
Route::middleware('auth')->group(function () {
    Route::post('/campaigns/{id}/favorite', [FavoriteCampaignController::class, 'store'])->name('campaigns.favorite');
    Route::delete('/campaigns/{id}/favorite', [FavoriteCampaignController::class, 'destroy'])->name('campaigns.unfavorite');
});

// Forgot and reset password
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// Create report
Route::middleware(['auth'])->group(function () {
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
});

// See notifications and mark as read
Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
});

//Comments
Route::middleware(['auth'])->group(function (){
    Route::post('/campaigns/{id}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');
});
    
//Contribute to Organization
Route::middleware('auth')->controller(ContributionController::class)->group(function () {
    Route::get('/organizations/{id}/contributions/create', 'showToOrganization')->name('organization.donate');
    Route::post('/organizations/{id}/contributions', 'storeOrganizationContribution')->name('organization.donate.post');
});

// Favorite and unfavorite organizations
Route::middleware('auth')->group(function () {
    Route::post('/organizations/{id}/favorite', [FavoriteOrganizationController::class, 'store'])->name('organizations.favorite');
    Route::delete('/organizations/{id}/favorite', [FavoriteOrganizationController::class, 'destroy'])->name('organizations.unfavorite');
});
