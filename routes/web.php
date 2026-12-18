<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DonationManageController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\MoneyDonationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RequestManageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\EsewaController;
use App\Http\Controllers\KhaltiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\UserHomeController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

Route::get('', function () {
    return view('welcome');
})->name('home');

// Login page
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// User home page (after login)
Route::get('/user/home', function () {
    return view('user.home');
})->name('user.home');

// Registration page (both donor & receiver)
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
// Add after your registration routes
Route::get('/email/verify', [VerificationController::class, 'show'])->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
Route::post('/email/verify/resend', [VerificationController::class, 'resend'])->name('verification.resend');

// Add after your verification routes
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// Login
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ==================== PROTECTED USER ROUTES (Requires Authentication) ====================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [UserProfileController::class, 'edit'])->name('user.profile');
    Route::post('/profile', [UserProfileController::class, 'update'])->name('user.profile.update');
    Route::post('/profile/location', [UserProfileController::class, 'updateLocation'])->name('user.location.update');
    Route::post('/profile/password', [UserProfileController::class, 'changePassword'])
        ->name('user.password.change');

    // User Home/Dashboard
    Route::get('/user/home', [UserHomeController::class, 'index'])->name('user.home');

    // Location management
    Route::post('/user/update-location', [UserHomeController::class, 'updateLocation'])->name('user.update.location');

    // Admin/Collection Center selection
    Route::post('/user/select-admin', [UserHomeController::class, 'selectAdmin'])->name('user.select.admin');
    Route::post('/user/clear-admin', [UserHomeController::class, 'clearAdmin'])->name('user.clear.admin');

    // Cloth management
    Route::get('/user/cloth/{id}', [UserHomeController::class, 'clothDetail'])->name('user.cloth.detail');
    Route::post('/user/request-cloth', [UserHomeController::class, 'requestCloth'])->name('user.request.cloth');
    Route::get('/category/{type}', [UserHomeController::class, 'categoryPage'])->name('user.category');

    // Searching
    Route::get('/user/search', [UserHomeController::class, 'search'])->name('user.search');
    Route::get('/user/recent-searches', [UserHomeController::class, 'getRecentSearches'])->name('user.recent-searches');
    Route::post('/user/refresh-recommendations', [UserHomeController::class, 'refreshRecommendations'])->name('user.refresh-recommendations');

    // Donation routes
    Route::get('/donate', [DonationController::class, 'create'])->name('user.donate');
    Route::post('/donate', [DonationController::class, 'store'])->name('user.donate.store');
    Route::get('/my-donations', [DonationController::class, 'myDonations'])->name('user.my-donations');
    Route::get('/donation/{id}', [DonationController::class, 'show'])->name('user.donation.show');
    Route::post('/donation/{id}/cancel', [DonationController::class, 'cancel'])->name('user.donation.cancel');

    // Cart routes
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/cart/check-items', [CartController::class, 'checkItems'])->name('cart.check-items');

    // Request routes
    Route::post('/request', [RequestController::class, 'store'])->name('user.request.store');
    Route::get('/my-requests', [RequestController::class, 'myRequests'])->name('user.my-requests');
    Route::get('/request/{id}', [RequestController::class, 'show'])->name('user.request.show');
    Route::post('/request/{id}/cancel', [RequestController::class, 'cancel'])->name('user.request.cancel');

    // Esewa and Khalti
    Route::get('/donate-money', function () {
        return view('user.donate-money');
    })->name('user.donate-money');

    // Esewa
    Route::post('/esewa/store', [EsewaController::class, 'store'])->name('esewa.store');
    Route::get('/esewa/pay', [EsewaController::class, 'pay'])->name('esewa.pay');
    Route::get('/esewa/success', [EsewaController::class, 'success'])->name('esewa.success');
    Route::get('/esewa/failure', [EsewaController::class, 'failure'])->name('esewa.failure');

    // Khalti
    Route::post('/khalti/initiate', [KhaltiController::class, 'initiate']);
    Route::get('/khalti/verify', [KhaltiController::class, 'verify'])->name('khalti.verify');
    Route::get('/khalti/success', [KhaltiController::class, 'khaltiSuccess'])->name('khalti.success');
    Route::get('/khalti/failure', [KhaltiController::class, 'khaltiFailure'])->name('khalti.failure');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('user.notifications');
    Route::get('/api/notifications/latest', [NotificationController::class, 'latest'])->name('user.notifications.latest');
    Route::post('/notifications/mark-read', [NotificationController::class, 'markAllAsRead'])->name('user.notifications.mark-read');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('user.notifications.read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('user.notifications.destroy');
});

Route::get('/admin/{id}/edit', [AdminController::class, 'edit'])->name('admin.edit');
Route::post('/admin/{id}/photo', [AdminController::class, 'updatePhoto'])->name('admin.update.photo');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest admin routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    // Authenticated admin routes
    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('dashboard');

        // Donation management
        Route::get('/donations', [DonationManageController::class, 'index'])->name('donations.index');
        Route::get('/donations/{id}', [DonationManageController::class, 'show'])->name('donations.show');
        Route::post('/donations/{id}/approve', [DonationManageController::class, 'approve'])->name('donations.approve');
        Route::post('/donations/{id}/reject', [DonationManageController::class, 'reject'])->name('donations.reject');
        Route::post('/donations/{id}/processing', [DonationManageController::class, 'processing'])->name('donations.processing');
        Route::post('/donations/{id}/complete', [DonationManageController::class, 'complete'])->name('donations.complete');
        Route::get('/admin/donations/export', [DonationManageController::class, 'export'])->name('donations.export');

        // Request Management Routes
        Route::get('/requests', [RequestManageController::class, 'index'])->name('requests.index');
        Route::get('/requests/{id}', [RequestManageController::class, 'show'])->name('requests.show');
        Route::post('/requests/{id}/approve', [RequestManageController::class, 'approve'])->name('requests.approve');
        Route::post('/requests/{id}/reject', [RequestManageController::class, 'reject'])->name('requests.reject');
        Route::post('/requests/{id}/complete', [RequestManageController::class, 'complete'])->name('requests.complete');
        Route::post('/requests/bulk-approve', [RequestManageController::class, 'bulkApprove'])->name('requests.bulk-approve');
        Route::get('/requests/filter/{status}', [RequestManageController::class, 'filter'])->name('requests.filter');
        Route::post('/requests/search', [RequestManageController::class, 'search'])->name('requests.search');
        Route::get('/admin/requests/export', [RequestManageController::class, 'export'])->name('requests.export');

        // Category Management
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{index}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{index}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Money Donation Report
        Route::get('/money-donations', [MoneyDonationController::class, 'index'])->name('money-donations.index');
        Route::get('/admin/money-donations/export', [MoneyDonationController::class, 'export'])->name('money-donations.export');

        // Inventory Routes
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
        Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
        Route::get('/inventory/low-stock', [InventoryController::class, 'lowStock'])->name('inventory.low-stock');
        Route::get('/inventory/{id}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
        Route::put('/inventory/{id}', [InventoryController::class, 'update'])->name('inventory.update');
        Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
        Route::get('/inventory/search-donor', [InventoryController::class, 'searchDonor'])->name('inventory.search-donor');
        Route::get('/inventory/get-donor/{id}', [InventoryController::class, 'getDonor'])->name('inventory.get-donor');

        // User Management Routes
        Route::get('/users/export', [UserController::class, 'export'])->name('users.export');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::get('/users/{id}/donations', [UserController::class, 'donations'])->name('users.donations');
        Route::get('/users/{id}/requests', [UserController::class, 'requests'])->name('users.requests');

        // Report Routes
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

        // Settings Routes
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings/profile', [SettingController::class, 'updateProfile'])->name('settings.profile');
        Route::post('/settings/add-admin', [SettingController::class, 'addAdmin'])->name('settings.add-admin');
        Route::delete('/settings/delete-admin/{id}', [SettingController::class, 'deleteAdmin'])->name('settings.delete-admin');
        Route::post('/settings/backup', [SettingController::class, 'backupDatabase'])->name('settings.backup');

        Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('admin.notifications.index');
        Route::get('/notifications/latest', [AdminNotificationController::class, 'latest'])->name('admin.notifications.latest');
        Route::post('/notifications/{id}/read', [AdminNotificationController::class, 'markAsRead'])->name('admin.notifications.read');
        Route::post('/notifications/mark-all-read', [AdminNotificationController::class, 'markAllRead'])->name('admin.notifications.mark-all-read');
        Route::delete('/notifications/{id}', [AdminNotificationController::class, 'destroy'])->name('admin.notifications.destroy');
    });
});

Route::get('/social/facebook', function () {
    return view('social.facebook');
})->name('social.facebook');

Route::get('/social/instagram', function () {
    return view('social.instagram');
})->name('social.instagram');

Route::get('/social/twitter', function () {
    return view('social.twitter');
})->name('social.twitter');

Route::get('/social/linkedin', function () {
    return view('social.linkedin');
})->name('social.linkedin');

// use App\Models\Notification;

// Route::get('/test-notification', function () {
//     $notification = Notification::create([
//         'user_id' => auth()->id(),
//         'message' => '🎉 Your Pusher notification is working!',
//         'is_read' => false,
//     ]);

//     return '✅ Notification sent! Check browser for real-time alert.';
// })->middleware('auth');

// use Illuminate\Support\Facades\Broadcast;

// // Route::post('/broadcasting/auth', function (Request $request) {
// //     return Broadcast::auth($request);
// // });

// Route::get('/test-broadcast-auth', function () {
//     $pusher = new Pusher\Pusher(
//         env('PUSHER_APP_KEY'),
//         env('PUSHER_APP_SECRET'),
//         env('PUSHER_APP_ID'),
//         ['cluster' => env('PUSHER_APP_CLUSTER')]
//     );

//     try {
//         $pusher->trigger('private-user.'.auth()->id(), 'test.event', ['message' => 'test']);

//         return '✅ Broadcasting works!';
//     } catch (Exception $e) {
//         return '❌ Error: '.$e->getMessage();
//     }
// })->middleware('auth');

// use App\Events\NewNotificationEvent;

// Route::get('/test-admin-notification', function () {
//     $adminId = 4; // Use your admin ID (from the console output)

//     // Create notification in database
//     $notification = Notification::create([
//         'user_id' => null,
//         'admin_id' => $adminId,
//         'message' => '🔔 Test notification at '.now()->format('H:i:s'),
//         'type' => 'system',
//         'is_read' => false,
//         'recipient_type' => 'admin',
//     ]);

//     // Manually broadcast the event
//     broadcast(new NewNotificationEvent($notification));

//     return '✅ Notification sent to admin.'.$adminId.' at '.now()->format('H:i:s');
// })->middleware('auth:admin');

use App\Models\Notification;

Route::get('/test-notification', function () {
    $notification = Notification::create([
        'user_id' => auth()->id(),
        'message' => '🎉 Your Pusher notification is working!',
        'is_read' => false,
    ]);

    return '✅ Notification sent! Check browser for real-time alert.';
})->middleware('auth');

Route::get('/test-broadcast-auth', function () {
    $pusher = new Pusher\Pusher(
        env('PUSHER_APP_KEY'),
        env('PUSHER_APP_SECRET'),
        env('PUSHER_APP_ID'),
        ['cluster' => env('PUSHER_APP_CLUSTER')]
    );

    try {
        $pusher->trigger('private-user.'.auth()->id(), 'test.event', ['message' => 'test']);

        return '✅ Broadcasting works!';
    } catch (Exception $e) {
        return '❌ Error: '.$e->getMessage();
    }
})->middleware('auth');

use App\Events\NewNotificationEvent;

Route::get('/test-admin-notification', function () {
    $adminId = 4; // Use your admin ID (from the console output)

    // Create notification in database
    $notification = Notification::create([
        'user_id' => null,
        'admin_id' => $adminId,
        'message' => '🔔 Test notification at '.now()->format('H:i:s'),
        'type' => 'system',
        'is_read' => false,
        'recipient_type' => 'admin',
    ]);

    // Manually broadcast the event
    broadcast(new NewNotificationEvent($notification));

    return '✅ Notification sent to admin.'.$adminId.' at '.now()->format('H:i:s');
})->middleware('auth:admin');
