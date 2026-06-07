<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HiddenGemController;
use App\Http\Controllers\DailyOfferController;
use App\Http\Controllers\GuestRequestController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\AdminApprovalController;
use Illuminate\Support\Facades\Route;
use App\Models\City;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// ================================================================
// 1. PUBLIC ROUTES (لا تحتاج تسجيل دخول)
// ================================================================

// الصفحة الرئيسية
Route::get('/', function () {
    $cities = City::all();
    return view('welcome', compact('cities'));
})->name('welcome');

// صفحات المحافظات والمعالم السياحية
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations');
Route::get('/destinations/{city}', [DestinationController::class, 'show'])->name('destinations.show');

// ================================================================
// 2. AUTH ROUTES (تسجيل الدخول والخروج)
// ================================================================
require __DIR__.'/auth.php';

// ================================================================
// 3. PROTECTED ROUTES (تتطلب تسجيل دخول)
// ================================================================
Route::middleware(['auth'])->group(function () {

    // ============================================================
    // 3.1 Unified Dashboard Redirect
    // ============================================================
    Route::get('/dashboard', function () {
        $role = strtolower(trim(auth()->user()->role ?? 'tourist'));
        $targetPath = match ($role) {
            'admin'      => '/admin/dashboard',
            'local'      => '/local/dashboard',
            'restaurant' => '/restaurant/dashboard',
            'hotel'      => '/hotel/dashboard',
            'assistant'  => '/guide/dashboard',  // إرسال المساعد إلى صفحة المرشد السياحي
            'guide'      => '/guide/dashboard',
            default      => '/tourist/dashboard',
        };
        return redirect($targetPath);
    })->name('dashboard');

    // ============================================================
    // 3.2 User Profile Routes
    // ============================================================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ============================================================
    // 3.3 Business Registration Routes (تسجيل النشاط التجاري)
    // ============================================================
    Route::prefix('business')->group(function () {
        Route::get('/register', [BusinessController::class, 'create'])->name('business.register');
        Route::post('/register', [BusinessController::class, 'store'])->name('business.register.store');
        Route::post('/resubmit', [BusinessController::class, 'resubmit'])->name('business.resubmit');
    });

    // ============================================================
    // 3.4 Guide Registration Routes (تسجيل الدليل السياحي)
    // ============================================================
    Route::prefix('guide')->group(function () {
        Route::post('/register', [GuideController::class, 'store'])->name('guide.register.store');
        Route::post('/resubmit', [GuideController::class, 'resubmit'])->name('guide.resubmit');
    });

    // ============================================================
    // 3.5 Restaurant Registration Routes (تسجيل المطعم)
    // ============================================================
    Route::prefix('restaurant')->group(function () {
        Route::post('/register', [RestaurantController::class, 'store'])->name('restaurant.register.store');
        Route::post('/resubmit', [RestaurantController::class, 'resubmit'])->name('restaurant.resubmit');
    });

    // ============================================================
    // 3.6 Hotel Registration Routes (تسجيل الفندق)
    // ============================================================
    Route::prefix('hotel')->group(function () {
        Route::post('/register', [HotelController::class, 'store'])->name('hotel.register.store');
        Route::post('/resubmit', [HotelController::class, 'resubmit'])->name('hotel.resubmit');
    });

    // ============================================================
    // 3.7 ADMIN DASHBOARD & APPROVALS (جميع Routes الموافقات)
    // ============================================================
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        
        // Dashboard
        Route::get('/dashboard', function () {
            return view('dashboards.admin');
        })->name('admin.dashboard');
        
        // Store Attraction (إضافة معلم سياحي من الأدمن)
        Route::post('/attraction/store', [AdminApprovalController::class, 'storeAttraction'])->name('admin.attraction.store');
        
        // Approvals Page
        Route::get('/approvals', [AdminApprovalController::class, 'index'])->name('admin.approvals');
        
        // Restaurant Approvals (موافقات المطاعم)
        Route::post('/restaurant/{id}/approve', [AdminApprovalController::class, 'approveRestaurant'])->name('admin.restaurant.approve');
        Route::post('/restaurant/{id}/reject', [AdminApprovalController::class, 'rejectRestaurant'])->name('admin.restaurant.reject');
        
        // Hotel Approvals (موافقات الفنادق)
        Route::post('/hotel/{id}/approve', [AdminApprovalController::class, 'approveHotel'])->name('admin.hotel.approve');
        Route::post('/hotel/{id}/reject', [AdminApprovalController::class, 'rejectHotel'])->name('admin.hotel.reject');
        
        // Business Approvals (النشاط التجاري - للمساعدين)
        Route::post('/business/{id}/approve', [AdminApprovalController::class, 'approveBusiness'])->name('admin.business.approve');
        Route::post('/business/{id}/reject', [AdminApprovalController::class, 'rejectBusiness'])->name('admin.business.reject');
        
        // Guide Approvals (الأدلاء من GuideProfile)
        Route::post('/guide/{id}/approve', [AdminApprovalController::class, 'approveGuide'])->name('admin.guide.approve');
        Route::post('/guide/{id}/reject', [AdminApprovalController::class, 'rejectGuide'])->name('admin.guide.reject');
        
        // Attraction Approvals (الأماكن السياحية)
        Route::post('/attraction/{id}/approve', [AdminApprovalController::class, 'approveAttraction'])->name('admin.attraction.approve');
        Route::post('/attraction/{id}/reject', [AdminApprovalController::class, 'rejectAttraction'])->name('admin.attraction.reject');
        
        // Hidden Gem Approvals (اكتشافات المواطنين)
        Route::post('/hidden-gem/{id}/approve', [AdminApprovalController::class, 'approveHiddenGem'])->name('admin.hidden-gem.approve');
        Route::post('/hidden-gem/{id}/reject', [AdminApprovalController::class, 'rejectHiddenGem'])->name('admin.hidden-gem.reject');
    });

    // ============================================================
    // 3.8 ROLE-BASED DASHBOARDS
    // ============================================================

    // ---------- Local Dashboard (المواطن) ----------
    Route::middleware(['role:local'])->prefix('local')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboards.local');
        })->name('local.dashboard');
        
        Route::post('/hidden-gems', [HiddenGemController::class, 'store'])->name('local.hidden-gems.store');
    });

    // ---------- Tourist Dashboard (السائح) ----------
    Route::middleware(['role:tourist'])->prefix('tourist')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboards.tourist');
        })->name('tourist.dashboard');
    });

    // ---------- Restaurant Dashboard (المطعم) ----------
    Route::middleware(['role:restaurant'])->prefix('restaurant')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboards.restaurant');
        })->name('restaurant.dashboard');
        
        Route::post('/offers', [DailyOfferController::class, 'store'])->name('restaurant.offers.store');
        Route::patch('/offers/{offer}/toggle', [DailyOfferController::class, 'toggle'])->name('restaurant.offers.toggle');
    });

    // ---------- Hotel Dashboard (الفندق) ----------
    Route::middleware(['role:hotel'])->prefix('hotel')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboards.hotel');
        })->name('hotel.dashboard');
        
        Route::patch('/requests/{guestRequest}/status', [GuestRequestController::class, 'updateStatus'])->name('hotel.requests.update');
    });

    // ---------- Assistant Dashboard (المساعد) ----------
    // ملاحظة: المستخدم من نوع assistant يتم توجيهه إلى guide dashboard
    // هذا الـ Route موجود للتوافق ولكن لا يتم استخدامه حالياً
    Route::middleware(['role:assistant'])->prefix('assistant')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboards.guide');
        })->name('assistant.dashboard');
    });

    // ---------- Guide Dashboard (الدليل السياحي) ----------
    Route::middleware(['role:guide'])->prefix('guide')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboards.guide');
        })->name('guide.dashboard');
    });

});

// ================================================================
// 4. DEBUG ROUTES (للاختبار فقط - يُفضل تعطيلها في الإنتاج)
// ================================================================
if (app()->environment('local')) {
    Route::get('/debug/destinations/{id}', function ($id) {
        $city = City::with(['hotels', 'restaurants', 'attractions', 'guides', 'offers'])->find($id);
        return view('destinations.debug', compact('city'));
    });
}