@php
    use App\Models\BusinessProfile;
    use App\Models\Attraction;
    use App\Models\HiddenGem;
    use App\Models\GuideProfile;
    use App\Models\RestaurantProfile;
    use App\Models\HotelProfile;
    use App\Models\City;
    
    // Fetch stats
    $totalUsers = \App\Models\User::count();
    $totalAttractions = Attraction::count();
    $totalCities = City::count();
    $totalBusiness = BusinessProfile::count();
    $totalGuides = GuideProfile::count();
    $totalHiddenGems = HiddenGem::count();
    $totalRestaurants = RestaurantProfile::count();
    $totalHotels = HotelProfile::count();

    // Fetch pending requests - المطاعم
    $pendingRestaurants = RestaurantProfile::with(['user', 'city'])
        ->where('status', 'pending')
        ->latest()
        ->get();
    
    // Fetch pending requests - الفنادق
    $pendingHotels = HotelProfile::with(['user', 'city'])
        ->where('status', 'pending')
        ->latest()
        ->get();
    
    // Fetch pending requests - Business (أدلاء من BusinessProfile)
    $pendingBusiness = BusinessProfile::with(['user', 'city'])
        ->where('status', 'pending')
        ->whereIn('type', ['guide', 'assistant'])
        ->latest()
        ->get();
    
    // Fetch pending requests - أماكن سياحية
    $pendingAttractions = Attraction::with(['city', 'submitter'])
        ->where('status', 'pending')
        ->latest()
        ->get();
    
    // Fetch pending requests - أدلاء من GuideProfile
    $pendingGuides = GuideProfile::with(['user', 'city'])
        ->where('status', 'pending')
        ->latest()
        ->get();
    
    // Fetch pending requests - اكتشافات
    $pendingHiddenGems = HiddenGem::with(['user', 'city'])
        ->where('status', 'pending')
        ->latest()
        ->get();
    
    // جلب المدن للنموذج
    $citiesList = City::all();
    
    // Approval statistics
    $approvedRestaurants = RestaurantProfile::where('status', 'approved')->count();
    $pendingRestaurantsCount = RestaurantProfile::where('status', 'pending')->count();
    $approvedHotels = HotelProfile::where('status', 'approved')->count();
    $pendingHotelsCount = HotelProfile::where('status', 'pending')->count();
    $approvedGuides = GuideProfile::where('status', 'approved')->count();
    $pendingGuidesCount = GuideProfile::where('status', 'pending')->count();
    $approvedAttractions = Attraction::where('status', 'approved')->count();
    $pendingAttractionsCount = Attraction::where('status', 'pending')->count();

    // جلب آخر الأماكن السياحية المضافة (معتمدة)
    $latestAttractions = Attraction::with(['city', 'submitter'])
        ->where('status', 'approved')
        ->orderBy('created_at', 'desc')
        ->take(10)
        ->get();

    // جلب جميع الأماكن السياحية للجدول
    $allAttractions = Attraction::with(['city', 'submitter'])
        ->orderBy('created_at', 'desc')
        ->get();
    
    // دالة للحصول على رابط الصورة
    function getImageUrl($imageUrl, $name) {
        if ($imageUrl && filter_var($imageUrl, FILTER_VALIDATE_URL)) {
            return $imageUrl;
        }
        if ($imageUrl && file_exists(public_path($imageUrl))) {
            return $imageUrl;
        }
        return 'https://placehold.co/800x400/1a1a1a/F5C518?text=' . urlencode($name);
    }
@endphp

@extends('layouts.dashboard')

@section('content')
<div class="theme-admin flex h-screen w-full bg-[#0a0a0a] text-white font-sans overflow-hidden transition-colors duration-500"
     style="--dynamic-primary: #F5C518; --dynamic-glow: rgba(245, 197, 24, 0.4);"
     x-data="adminDashboard()"
     :dir="language === 'ar' ? 'rtl' : 'ltr'">

    <aside class="w-72 bg-[#121212] border-r border-[#2a2a2a] flex-shrink-0 hidden md:flex flex-col z-[60] transition-all duration-300 shadow-[4px_0_30px_var(--dynamic-glow)]"
           :class="{'block absolute inset-y-0 left-0': sidebarOpen, 'hidden': !sidebarOpen}">

        <div class="p-6 border-b border-[#2a2a2a] flex justify-between items-center bg-gradient-to-b from-[#1a1a1a] to-[#121212]">
             <a href="/" class="flex items-center gap-3 no-underline group">
                <div class="p-2 bg-gradient-to-br from-[#F5C518] to-[#D4AF37] rounded-xl shadow-[0_0_20px_var(--dynamic-glow)] transform group-hover:rotate-12 transition-all duration-300">
                    <svg viewBox="0 0 100 100" fill="none" class="w-8 h-8 text-black">
                        <path d="M50 0L57.5 35L93.3 25L70 50L93.3 75L57.5 65L50 100L42.5 65L6.7 75L30 50L6.7 25L42.5 35L50 0Z" fill="currentColor"/>
                    </svg>
                </div>
                <div>
                    <span class="block text-2xl font-black font-serif text-transparent bg-clip-text bg-gradient-to-r from-[#F5C518] to-[#FFF0B3] tracking-wider">Wayn Admin</span>
                    <span class="block text-xs text-[#D4AF37] font-bold uppercase tracking-widest">Supreme Command</span>
                </div>
             </a>
             <button @click="sidebarOpen = false" class="md:hidden text-gray-500 hover:text-[#F5C518] bg-transparent border-none cursor-pointer">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
             </button>
        </div>

        <nav class="flex-1 p-5 space-y-3 overflow-y-auto">
            <button @click="activeTab = 'overview'"
                    class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer"
                    :class="activeTab === 'overview' ? 'bg-[#F5C518]/10 border-[#F5C518]/30 text-[#F5C518] shadow-[0_0_15px_var(--dynamic-glow)]' : 'text-gray-400 hover:bg-[#1a1a1a] hover:text-white'">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                <span x-text="language === 'ar' ? 'لوحة القيادة' : 'Dashboard'"></span>
            </button>

            <button @click="activeTab = 'restaurants'"
                    class="w-full flex items-center justify-between p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer"
                    :class="activeTab === 'restaurants' ? 'bg-[#F5C518]/10 border-[#F5C518]/30 text-[#F5C518] shadow-[0_0_15px_var(--dynamic-glow)]' : 'text-gray-400 hover:bg-[#1a1a1a] hover:text-white'">
                <div class="flex items-center gap-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                    <span x-text="language === 'ar' ? 'المطاعم' : 'Restaurants'"></span>
                </div>
                @if($pendingRestaurants->count() > 0)
                <span class="bg-red-500 text-white text-xs font-black px-2 py-0.5 rounded-full animate-pulse">{{ $pendingRestaurants->count() }}</span>
                @endif
            </button>

            <button @click="activeTab = 'hotels'"
                    class="w-full flex items-center justify-between p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer"
                    :class="activeTab === 'hotels' ? 'bg-[#F5C518]/10 border-[#F5C518]/30 text-[#F5C518] shadow-[0_0_15px_var(--dynamic-glow)]' : 'text-gray-400 hover:bg-[#1a1a1a] hover:text-white'">
                <div class="flex items-center gap-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <span x-text="language === 'ar' ? 'الفنادق' : 'Hotels'"></span>
                </div>
                @if($pendingHotels->count() > 0)
                <span class="bg-red-500 text-white text-xs font-black px-2 py-0.5 rounded-full animate-pulse">{{ $pendingHotels->count() }}</span>
                @endif
            </button>

            <button @click="activeTab = 'guides'"
                    class="w-full flex items-center justify-between p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer"
                    :class="activeTab === 'guides' ? 'bg-[#F5C518]/10 border-[#F5C518]/30 text-[#F5C518] shadow-[0_0_15px_var(--dynamic-glow)]' : 'text-gray-400 hover:bg-[#1a1a1a] hover:text-white'">
                <div class="flex items-center gap-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                    <span x-text="language === 'ar' ? 'أدلاء سياحيين' : 'Tour Guides'"></span>
                </div>
                @if($pendingBusiness->count() + $pendingGuides->count() > 0)
                <span class="bg-red-500 text-white text-xs font-black px-2 py-0.5 rounded-full animate-pulse">{{ $pendingBusiness->count() + $pendingGuides->count() }}</span>
                @endif
            </button>

            <button @click="activeTab = 'attractions'"
                    class="w-full flex items-center justify-between p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer"
                    :class="activeTab === 'attractions' ? 'bg-[#F5C518]/10 border-[#F5C518]/30 text-[#F5C518] shadow-[0_0_15px_var(--dynamic-glow)]' : 'text-gray-400 hover:bg-[#1a1a1a] hover:text-white'">
                <div class="flex items-center gap-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span x-text="language === 'ar' ? 'أماكن سياحية' : 'Attractions'"></span>
                </div>
                @if($pendingAttractions->count() > 0)
                <span class="bg-red-500 text-white text-xs font-black px-2 py-0.5 rounded-full animate-pulse">{{ $pendingAttractions->count() }}</span>
                @endif
            </button>

            <button @click="activeTab = 'hidden_gems'"
                    class="w-full flex items-center justify-between p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer"
                    :class="activeTab === 'hidden_gems' ? 'bg-[#F5C518]/10 border-[#F5C518]/30 text-[#F5C518] shadow-[0_0_15px_var(--dynamic-glow)]' : 'text-gray-400 hover:bg-[#1a1a1a] hover:text-white'">
                <div class="flex items-center gap-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                    <span x-text="language === 'ar' ? 'اكتشافات جديدة' : 'Hidden Gems'"></span>
                </div>
                @if($pendingHiddenGems->count() > 0)
                <span class="bg-red-500 text-white text-xs font-black px-2 py-0.5 rounded-full animate-pulse">{{ $pendingHiddenGems->count() }}</span>
                @endif
            </button>

            <!-- تبويب إضافة معلم سياحي -->
            <button @click="activeTab = 'add_attraction'"
                    class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer"
                    :class="activeTab === 'add_attraction' ? 'bg-[#F5C518]/10 border-[#F5C518]/30 text-[#F5C518] shadow-[0_0_15px_var(--dynamic-glow)]' : 'text-gray-400 hover:bg-[#1a1a1a] hover:text-white'">
                <div class="flex items-center gap-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span x-text="language === 'ar' ? ' إضافة معلم سياحي' : ' Add Attraction'"></span>
                </div>
            </button>
        </nav>

        <div class="p-6 border-t border-[#2a2a2a] space-y-3">
            <a href="/" class="flex items-center justify-center gap-3 px-4 py-3 rounded-xl border border-[#2a2a2a] text-gray-400 hover:text-white hover:border-[#F5C518] transition-all no-underline font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span x-text="language === 'ar' ? 'العودة للموقع' : 'Back to Website'"></span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-3 px-4 py-3 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 hover:bg-red-500 hover:text-white transition-all font-black cursor-pointer uppercase tracking-widest text-[10px]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span x-text="language === 'ar' ? 'تسجيل الخروج' : 'Logout'"></span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        <header class="h-24 bg-[#121212]/90 backdrop-blur-xl border-b border-[#2a2a2a] flex items-center justify-between px-6 lg:px-10 z-50 sticky top-0 shadow-lg">
             <div class="flex items-center gap-4">
                 <button @click="sidebarOpen = true" class="md:hidden text-gray-400 hover:text-[#F5C518] cursor-pointer bg-transparent border-none">
                     <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                 </button>
                 <h2 class="text-3xl font-black text-white hidden sm:block">
                     <span x-text="language === 'ar' ? 'مرحباً أدمن، ' : 'Welcome, '"></span>
                     <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#F5C518] to-[#D4AF37]">{{ Auth::user()->name ?? 'Admin' }}</span> 👑
                 </h2>
             </div>
             <div class="flex items-center gap-6">
                <button @click="toggleLang()" class="w-12 h-12 rounded-2xl border border-[#2a2a2a] bg-[#1a1a1a] hover:border-[#F5C518] text-sm font-bold text-gray-200 cursor-pointer transition-all">
                    <span x-text="language === 'en' ? 'ع' : 'EN'"></span>
                </button>
             </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 md:p-10 relative bg-transparent z-10">
            
            <!-- ========== OVERVIEW TAB ========== -->
            <div x-show="activeTab === 'overview'" x-transition x-cloak>
                <!-- 1️⃣ إحصائيات المطاعم والفنادق والأدلاء -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                    <div class="bg-[#121212] border border-[#2a2a2a] p-8 rounded-[2rem] group hover:border-[#F5C518]/50 transition-all">
                        <p class="text-gray-500 font-black uppercase text-xs tracking-widest mb-2">Total Users</p>
                        <h3 class="text-5xl font-black text-white group-hover:text-[#F5C518] transition-colors">{{ $totalUsers }}</h3>
                    </div>
                    <div class="bg-[#121212] border border-[#2a2a2a] p-8 rounded-[2rem] group hover:border-[#F5C518]/50 transition-all">
                        <p class="text-gray-500 font-black uppercase text-xs tracking-widest mb-2">Restaurants</p>
                        <h3 class="text-5xl font-black text-white group-hover:text-[#F5C518] transition-colors">{{ $totalRestaurants }}</h3>
                    </div>
                    <div class="bg-[#121212] border border-[#2a2a2a] p-8 rounded-[2rem] group hover:border-[#F5C518]/50 transition-all">
                        <p class="text-gray-500 font-black uppercase text-xs tracking-widest mb-2">Hotels</p>
                        <h3 class="text-5xl font-black text-white group-hover:text-[#F5C518] transition-colors">{{ $totalHotels }}</h3>
                    </div>
                    <div class="bg-gradient-to-br from-[#F5C518] to-[#D4AF37] p-8 rounded-[2rem] text-black">
                        <p class="font-black uppercase text-xs tracking-widest mb-2">System Status</p>
                        <h3 class="text-4xl font-black">OPERATIONAL</h3>
                    </div>
                </div>

                <!-- 2️⃣ إحصائيات الموافقات -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                    <div class="bg-[#121212] border border-[#2a2a2a] rounded-2xl p-6">
                        <h3 class="text-xl font-bold text-white mb-4">🍽️ المطاعم</h3>
                        <div class="flex justify-between items-center">
                            <div class="text-center flex-1"><div class="text-3xl font-bold text-emerald-500">{{ $approvedRestaurants }}</div><p class="text-gray-400 text-sm">معتمد</p></div>
                            <div class="text-center flex-1"><div class="text-3xl font-bold text-yellow-500">{{ $pendingRestaurantsCount }}</div><p class="text-gray-400 text-sm">قيد المراجعة</p></div>
                        </div>
                    </div>
                    <div class="bg-[#121212] border border-[#2a2a2a] rounded-2xl p-6">
                        <h3 class="text-xl font-bold text-white mb-4">🏨 الفنادق</h3>
                        <div class="flex justify-between items-center">
                            <div class="text-center flex-1"><div class="text-3xl font-bold text-emerald-500">{{ $approvedHotels }}</div><p class="text-gray-400 text-sm">معتمد</p></div>
                            <div class="text-center flex-1"><div class="text-3xl font-bold text-yellow-500">{{ $pendingHotelsCount }}</div><p class="text-gray-400 text-sm">قيد المراجعة</p></div>
                        </div>
                    </div>
                    <div class="bg-[#121212] border border-[#2a2a2a] rounded-2xl p-6">
                        <h3 class="text-xl font-bold text-white mb-4">🧭 الأدلاء السياحيين</h3>
                        <div class="flex justify-between items-center">
                            <div class="text-center flex-1"><div class="text-3xl font-bold text-emerald-500">{{ $approvedGuides }}</div><p class="text-gray-400 text-sm">معتمد</p></div>
                            <div class="text-center flex-1"><div class="text-3xl font-bold text-yellow-500">{{ $pendingGuidesCount }}</div><p class="text-gray-400 text-sm">قيد المراجعة</p></div>
                        </div>
                    </div>
                </div>

                <!-- 3️⃣ آخر الأماكن السياحية المضافة -->
                <div class="bg-[#121212] border border-[#2a2a2a] rounded-[2rem] p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-black text-white">🏛️ آخر الأماكن السياحية المضافة</h3>
                        <span class="text-gray-400 text-sm">أحدث 10 أماكن</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left rtl:text-right">
                            <thead class="border-b border-gray-800">
                                <tr><th class="pb-3 text-gray-400 font-bold">#</th><th class="pb-3 text-gray-400 font-bold">الاسم</th><th class="pb-3 text-gray-400 font-bold">المدينة</th><th class="pb-3 text-gray-400 font-bold">النوع</th><th class="pb-3 text-gray-400 font-bold">تاريخ الإضافة</th><th class="pb-3 text-gray-400 font-bold">الحالة</th></tr>
                            </thead>
                            <tbody>
                                @forelse($latestAttractions as $index => $attraction)
                                <tr class="border-b border-gray-800/50 hover:bg-white/5 transition">
                                    <td class="py-3">{{ $index + 1 }}</td>
                                    <td class="py-3"><span class="font-bold text-white">{{ $attraction->name }}</span><span class="text-gray-500 text-sm"> ({{ $attraction->name_ar }})</span></td>
                                    <td class="py-3 text-gray-300">{{ $attraction->city->name ?? 'N/A' }}</td>
                                    <td class="py-3"><span class="px-2 py-1 bg-purple-500/20 text-purple-400 rounded-lg text-xs">🏛️ {{ ucfirst($attraction->type) }}</span></td>
                                    <td class="py-3 text-gray-400 text-sm">{{ $attraction->created_at ? $attraction->created_at->format('Y/m/d') : 'غير محدد' }}</td>   
                                    <td class="py-3"><span class="px-3 py-1 bg-emerald-500/20 text-emerald-400 rounded-full text-xs font-bold">✅ معتمد</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="py-8 text-center text-gray-400">لا توجد أماكن سياحية مضافة بعد</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- طلبات الانتظار (اختياري - يمكن الاحتفاظ بها أو إزالتها) -->
                <div class="bg-[#121212] border border-[#2a2a2a] rounded-[2.5rem] p-8 mt-10">
                    <h3 class="text-2xl font-black text-white mb-6">طلبات الانتظار</h3>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                        <div class="bg-[#1a1a1a] rounded-2xl p-6 text-center">
                            <div class="text-3xl font-bold text-[#F5C518]">{{ $pendingRestaurants->count() }}</div>
                            <p class="text-gray-400 text-sm mt-2">مطاعم</p>
                        </div>
                        <div class="bg-[#1a1a1a] rounded-2xl p-6 text-center">
                            <div class="text-3xl font-bold text-[#F5C518]">{{ $pendingHotels->count() }}</div>
                            <p class="text-gray-400 text-sm mt-2">فنادق</p>
                        </div>
                        <div class="bg-[#1a1a1a] rounded-2xl p-6 text-center">
                            <div class="text-3xl font-bold text-[#F5C518]">{{ $pendingBusiness->count() + $pendingGuides->count() }}</div>
                            <p class="text-gray-400 text-sm mt-2">أدلاء سياحيين</p>
                        </div>
                        <div class="bg-[#1a1a1a] rounded-2xl p-6 text-center">
                            <div class="text-3xl font-bold text-[#F5C518]">{{ $pendingAttractions->count() }}</div>
                            <p class="text-gray-400 text-sm mt-2">أماكن سياحية</p>
                        </div>
                        <div class="bg-[#1a1a1a] rounded-2xl p-6 text-center">
                            <div class="text-3xl font-bold text-[#F5C518]">{{ $pendingHiddenGems->count() }}</div>
                            <p class="text-gray-400 text-sm mt-2">اكتشافات جديدة</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========== RESTAURANTS TAB ========== -->
            <div x-show="activeTab === 'restaurants'" x-transition x-cloak>
                <div class="mb-10">
                    <h2 class="text-4xl font-black text-white mb-2">طلبات المطاعم</h2>
                    <p class="text-gray-400 text-lg">مراجعة طلبات تسجيل المطاعم الجديدة</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    @forelse($pendingRestaurants as $restaurant)
                    <div id="restaurant-{{ $restaurant->id }}" class="bg-[#121212] border border-[#2a2a2a] rounded-2xl overflow-hidden hover:border-[#F5C518]/50 transition-all">
                        <div class="h-48 relative bg-[#1a1a1a]">
                            <img src="{{ getImageUrl($restaurant->image_url, $restaurant->restaurant_name) }}" class="w-full h-full object-cover" alt="{{ $restaurant->restaurant_name }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#121212] via-transparent to-transparent"></div>
                            <div class="absolute top-4 left-4 px-3 py-1 bg-orange-500 text-white font-black rounded-lg text-xs">🍽️ مطعم</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-black text-white mb-2">{{ $restaurant->restaurant_name }}</h3>
                            <p class="text-gray-400 text-sm mb-4">{{ Str::limit($restaurant->description ?? 'لا يوجد وصف', 100) }}</p>
                            <div class="flex justify-between items-center mb-4">
                                <div><p class="text-gray-500 text-xs">المالك</p><p class="text-white font-bold text-sm">{{ $restaurant->user->name }}</p><p class="text-gray-500 text-xs mt-1">{{ $restaurant->user->email }}</p></div>
                                <div><p class="text-gray-500 text-xs">المدينة</p><p class="text-white font-bold text-sm">{{ $restaurant->city->name ?? 'غير محدد' }}</p></div>
                            </div>
                            @if($restaurant->phone)<div class="mb-4"><p class="text-gray-500 text-xs">رقم الهاتف</p><p class="text-white text-sm">{{ $restaurant->phone }}</p></div>@endif
                            @if($restaurant->menu_url)<div class="mb-4"><p class="text-gray-500 text-xs">رابط القائمة</p><a href="{{ $restaurant->menu_url }}" target="_blank" class="text-[#F5C518] text-sm hover:underline">{{ Str::limit($restaurant->menu_url, 40) }}</a></div>@endif
                            <div class="flex gap-3">
                                <button onclick="processRestaurant({{ $restaurant->id }}, 'approve')" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition">✅ اعتماد</button>
                                <button onclick="processRestaurant({{ $restaurant->id }}, 'reject')" class="flex-1 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white py-3 rounded-xl font-bold transition">❌ رفض</button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-16 bg-[#121212] rounded-2xl"><div class="text-6xl mb-4">🍽️</div><p class="text-gray-400 text-lg">لا توجد طلبات مطاعم جديدة</p></div>
                    @endforelse
                </div>
            </div>

            <!-- ========== HOTELS TAB ========== -->
            <div x-show="activeTab === 'hotels'" x-transition x-cloak>
                <div class="mb-10">
                    <h2 class="text-4xl font-black text-white mb-2">طلبات الفنادق</h2>
                    <p class="text-gray-400 text-lg">مراجعة طلبات تسجيل الفنادق الجديدة</p>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    @forelse($pendingHotels as $hotel)
                    <div id="hotel-{{ $hotel->id }}" class="bg-[#121212] border border-[#2a2a2a] rounded-2xl overflow-hidden hover:border-[#F5C518]/50 transition-all">
                        <div class="h-48 relative bg-[#1a1a1a]">
                            <img src="{{ getImageUrl($hotel->image_url, $hotel->hotel_name) }}" class="w-full h-full object-cover" alt="{{ $hotel->hotel_name }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#121212] via-transparent to-transparent"></div>
                            <div class="absolute top-4 left-4 px-3 py-1 bg-blue-500 text-white font-black rounded-lg text-xs">🏨 فندق</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-black text-white mb-2">{{ $hotel->hotel_name }}</h3>
                            <p class="text-gray-400 text-sm mb-4">{{ Str::limit($hotel->description ?? 'لا يوجد وصف', 100) }}</p>
                            <div class="flex justify-between items-center mb-4">
                                <div><p class="text-gray-500 text-xs">المالك</p><p class="text-white font-bold text-sm">{{ $hotel->user->name }}</p></div>
                                <div><p class="text-gray-500 text-xs">المدينة</p><p class="text-white font-bold text-sm">{{ $hotel->city->name ?? 'غير محدد' }}</p></div>
                            </div>
                            @if($hotel->address)<div class="mb-4"><p class="text-gray-500 text-xs">العنوان</p><p class="text-white text-sm">{{ $hotel->address }}</p></div>@endif
                            @if($hotel->phone)<div class="mb-4"><p class="text-gray-500 text-xs">رقم الهاتف</p><p class="text-white text-sm">{{ $hotel->phone }}</p></div>@endif
                            @if($hotel->stars)<div class="mb-4"><p class="text-gray-500 text-xs">التقييم</p><p class="text-yellow-500 text-sm">{{ str_repeat('⭐', $hotel->stars) }}</p></div>@endif
                            <div class="flex gap-3">
                                <button onclick="processHotel({{ $hotel->id }}, 'approve')" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition">✅ اعتماد</button>
                                <button onclick="processHotel({{ $hotel->id }}, 'reject')" class="flex-1 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white py-3 rounded-xl font-bold transition">❌ رفض</button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-16 bg-[#121212] rounded-2xl"><div class="text-6xl mb-4">🏨</div><p class="text-gray-400 text-lg">لا توجد طلبات فنادق جديدة</p></div>
                    @endforelse
                </div>
            </div>

            <!-- ========== GUIDES TAB ========== -->
            <div x-show="activeTab === 'guides'" x-transition x-cloak>
                <div class="mb-10">
                    <h2 class="text-4xl font-black text-white mb-2">طلبات الأدلاء السياحيين</h2>
                    <p class="text-gray-400 text-lg">مراجعة طلبات التسجيل كدليل سياحي</p>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    @forelse($pendingBusiness as $business)
                    <div id="business-{{ $business->id }}" class="bg-[#121212] border border-[#2a2a2a] rounded-2xl overflow-hidden hover:border-[#F5C518]/50 transition-all">
                        <div class="h-48 relative bg-[#1a1a1a]">
                            <img src="{{ getImageUrl($business->image_url, $business->name) }}" class="w-full h-full object-cover" alt="{{ $business->name }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#121212] via-transparent to-transparent"></div>
                            <div class="absolute top-4 left-4 px-3 py-1 bg-green-500 text-white font-black rounded-lg text-xs">🧭 دليل سياحي</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-black text-white mb-2">{{ $business->name }}</h3>
                            <p class="text-gray-400 text-sm mb-4">{{ Str::limit($business->description ?? 'لا يوجد وصف', 100) }}</p>
                            <div class="flex justify-between items-center mb-4">
                                <div><p class="text-gray-500 text-xs">المالك</p><p class="text-white font-bold text-sm">{{ $business->user->name }}</p></div>
                                <div><p class="text-gray-500 text-xs">المدينة</p><p class="text-white font-bold text-sm">{{ $business->city->name ?? 'غير محدد' }}</p></div>
                            </div>
                            <div class="flex gap-3">
                                <button onclick="processBusiness({{ $business->id }}, 'approve')" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition">✅ اعتماد</button>
                                <button onclick="processBusiness({{ $business->id }}, 'reject')" class="flex-1 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white py-3 rounded-xl font-bold transition">❌ رفض</button>
                            </div>
                        </div>
                    </div>
                    @empty @endforelse
                    @forelse($pendingGuides as $guide)
                    <div id="guide-{{ $guide->id }}" class="bg-[#121212] border border-[#2a2a2a] rounded-2xl overflow-hidden hover:border-[#F5C518]/50 transition-all">
                        <div class="h-48 relative bg-[#1a1a1a]">
                            <img src="{{ getImageUrl($guide->image_url, $guide->user->name) }}" class="w-full h-full object-cover" alt="{{ $guide->user->name }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#121212] via-transparent to-transparent"></div>
                            <div class="absolute top-4 left-4 px-3 py-1 bg-green-500 text-white font-black rounded-lg text-xs">🧭 دليل سياحي</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-black text-white mb-2">{{ $guide->user->name }}</h3>
                            <p class="text-gray-400 text-sm mb-2">{{ Str::limit($guide->bio ?? 'لا يوجد سيرة ذاتية', 100) }}</p>
                            <p class="text-[#F5C518] text-sm mb-2">🗣️ {{ $guide->languages ?? 'عربي, إنجليزي' }}</p>
                            <p class="text-white text-sm mb-4">💰 {{ $guide->price_per_day ?? 'غير محدد' }} JOD/اليوم</p>
                            <div class="flex gap-3">
                                <button onclick="processGuide({{ $guide->id }}, 'approve')" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition">✅ اعتماد</button>
                                <button onclick="processGuide({{ $guide->id }}, 'reject')" class="flex-1 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white py-3 rounded-xl font-bold transition">❌ رفض</button>
                            </div>
                        </div>
                    </div>
                    @empty
                    @if($pendingBusiness->count() == 0 && $pendingGuides->count() == 0)
                    <div class="col-span-full text-center py-16 bg-[#121212] rounded-2xl"><div class="text-6xl mb-4">🧭</div><p class="text-gray-400 text-lg">لا توجد طلبات أدلاء سياحيين جديدة</p></div>
                    @endif
                    @endforelse
                </div>
            </div>

            <!-- ========== ATTRACTIONS TAB (بدون أزرار موافقة) ========== -->
            <div x-show="activeTab === 'attractions'" x-transition x-cloak>
                <div class="mb-10"><h2 class="text-4xl font-black text-white mb-2">الأماكن السياحية</h2><p class="text-gray-400 text-lg">عرض جميع الأماكن السياحية المضافة (معتمدة وقيد المراجعة)</p></div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-[#121212] border border-[#2a2a2a] rounded-2xl p-6 text-center"><div class="text-3xl font-bold text-emerald-500">{{ $approvedAttractions }}</div><p class="text-gray-400 text-sm mt-1">الأماكن المعتمدة</p></div>
                    <div class="bg-[#121212] border border-[#2a2a2a] rounded-2xl p-6 text-center"><div class="text-3xl font-bold text-yellow-500">{{ $pendingAttractionsCount }}</div><p class="text-gray-400 text-sm mt-1">الأماكن قيد المراجعة</p></div>
                </div>
                <div class="bg-[#121212] border border-[#2a2a2a] rounded-2xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left rtl:text-right">
                            <thead class="bg-[#1a1a1a] border-b border-[#2a2a2a]"><tr><th class="p-4 text-gray-400 font-bold">الصورة</th><th class="p-4 text-gray-400 font-bold">الاسم</th><th class="p-4 text-gray-400 font-bold">المدينة</th><th class="p-4 text-gray-400 font-bold">النوع</th><th class="p-4 text-gray-400 font-bold">المضيف</th><th class="p-4 text-gray-400 font-bold">تاريخ الإضافة</th><th class="p-4 text-gray-400 font-bold">الحالة</th></tr></thead>
                            <tbody class="divide-y divide-gray-800">
                                @forelse($allAttractions as $attraction)
                                <tr class="hover:bg-white/5 transition">
                                    <td class="p-4"><div class="w-12 h-12 rounded-lg overflow-hidden bg-[#1a1a1a]"><img src="{{ $attraction->image_url ?? 'https://placehold.co/100x100/1a1a1a/F5C518?text=' . urlencode($attraction->name) }}" class="w-full h-full object-cover"></div></td>
                                    <td class="p-4"><div class="font-bold text-white">{{ $attraction->name }}</div><div class="text-gray-500 text-sm">{{ $attraction->name_ar }}</div></td>
                                    <td class="p-4 text-gray-300">{{ $attraction->city->name ?? 'N/A' }}</td>
                                    <td class="p-4">@if($attraction->type == 'historical')<span class="px-2 py-1 bg-purple-500/20 text-purple-400 rounded-lg text-xs">🏛️ تاريخي</span>@elseif($attraction->type == 'nature')<span class="px-2 py-1 bg-green-500/20 text-green-400 rounded-lg text-xs">🌿 طبيعي</span>@elseif($attraction->type == 'religious')<span class="px-2 py-1 bg-blue-500/20 text-blue-400 rounded-lg text-xs">🕌 ديني</span>@elseif($attraction->type == 'entertainment')<span class="px-2 py-1 bg-pink-500/20 text-pink-400 rounded-lg text-xs">🎡 ترفيهي</span>@else<span class="px-2 py-1 bg-gray-500/20 text-gray-400 rounded-lg text-xs">📚 ثقافي</span>@endif</td>
                                    <td class="p-4 text-gray-400 text-sm">{{ $attraction->submitter->name ?? 'Admin' }}</td>
                                    <td class="p-4 text-gray-400 text-sm">{{ $attraction->created_at ? $attraction->created_at->format('Y/m/d') : 'غير محدد' }}</td>
                                    <td class="p-4">@if($attraction->status === 'approved')<span class="px-3 py-1 bg-emerald-500/20 text-emerald-400 rounded-full text-xs font-bold">✅ معتمد</span>@elseif($attraction->status === 'pending')<span class="px-3 py-1 bg-yellow-500/20 text-yellow-500 rounded-full text-xs font-bold">⏳ قيد المراجعة</span>@else<span class="px-3 py-1 bg-red-500/20 text-red-400 rounded-full text-xs font-bold">❌ مرفوض</span>@endif</td>
                                </tr>
                                @empty
                                <tr><td colspan="7" class="p-8 text-center text-gray-400">لا توجد أماكن سياحية مضافة بعد</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ========== HIDDEN GEMS TAB ========== -->
            <div x-show="activeTab === 'hidden_gems'" x-transition x-cloak>
                <div class="mb-10">
                    <h2 class="text-4xl font-black text-white mb-2">اكتشافات المواطنين</h2>
                    <p class="text-gray-400 text-lg">مراجعة الأماكن المخفية التي أضافها المواطنون</p>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    @forelse($pendingHiddenGems as $gem)
                    <div id="gem-{{ $gem->id }}" class="bg-[#121212] border border-[#2a2a2a] rounded-2xl overflow-hidden hover:border-[#F5C518]/50 transition-all">
                        <div class="h-48 relative bg-[#1a1a1a]">
                            <img src="{{ getImageUrl($gem->image_url, $gem->name) }}" class="w-full h-full object-cover" alt="{{ $gem->name }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#121212] via-transparent to-transparent"></div>
                            <div class="absolute top-4 left-4 px-3 py-1 bg-pink-500 text-white font-black rounded-lg text-xs">💎 اكتشاف جديد</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-black text-white mb-1">{{ $gem->name }}</h3>
                            <h4 class="text-lg text-[#F5C518] mb-2">{{ $gem->name_ar }}</h4>
                            <p class="text-gray-400 text-sm mb-4">{{ Str::limit($gem->description ?? 'لا يوجد وصف', 100) }}</p>
                            <div class="flex gap-3">
                                <button onclick="processHiddenGem({{ $gem->id }}, 'approve')" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition">✅ اعتماد</button>
                                <button onclick="processHiddenGem({{ $gem->id }}, 'reject')" class="flex-1 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white py-3 rounded-xl font-bold transition">❌ رفض</button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-16 bg-[#121212] rounded-2xl"><div class="text-6xl mb-4">💎</div><p class="text-gray-400 text-lg">لا توجد اكتشافات جديدة من المواطنين</p></div>
                    @endforelse
                </div>
            </div>

            <!-- ========== ADD ATTRACTION TAB ========== -->
            <div x-show="activeTab === 'add_attraction'" x-transition x-cloak>
                <div class="max-w-3xl mx-auto">
                    <div class="mb-10 text-center">
                        <h2 class="text-4xl font-black text-white mb-3">➕ إضافة معلم سياحي جديد</h2>
                        <p class="text-gray-400 text-lg">أضف معلماً سياحياً جديداً ليظهر مباشرة في صفحة المحافظة</p>
                    </div>

                    <div class="bg-[#121212] border border-[#2a2a2a] rounded-2xl p-8 shadow-2xl">
                        <form id="addAttractionForm" @submit.prevent="submitAttraction" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-gray-400 font-bold mb-2">الاسم (English) *</label>
                                    <input type="text" name="name" x-model="attractionForm.name" required
                                           class="w-full bg-[#0a0a0a] border border-[#2a2a2a] rounded-xl px-4 py-3 text-white focus:border-[#F5C518] focus:outline-none transition"
                                           placeholder="e.g. Amman Citadel">
                                </div>
                                <div>
                                    <label class="block text-gray-400 font-bold mb-2">الاسم (Arabic) *</label>
                                    <input type="text" name="name_ar" x-model="attractionForm.name_ar" required
                                           class="w-full bg-[#0a0a0a] border border-[#2a2a2a] rounded-xl px-4 py-3 text-white focus:border-[#F5C518] focus:outline-none transition"
                                           placeholder="مثال: قلعة عمان">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-gray-400 font-bold mb-2">المدينة *</label>
                                    <select name="city_id" x-model="attractionForm.city_id" required
                                            class="w-full bg-[#0a0a0a] border border-[#2a2a2a] rounded-xl px-4 py-3 text-white focus:border-[#F5C518] focus:outline-none transition">
                                        <option value="">اختر المدينة</option>
                                        @foreach($citiesList as $city)
                                            <option value="{{ $city->id }}">{{ $city->name }} - {{ $city->name_ar }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-400 font-bold mb-2">نوع المعلم</label>
                                    <select name="type" x-model="attractionForm.type"
                                            class="w-full bg-[#0a0a0a] border border-[#2a2a2a] rounded-xl px-4 py-3 text-white focus:border-[#F5C518] focus:outline-none transition">
                                        <option value="historical">🏛️ تاريخي / Historical</option>
                                        <option value="nature">🌿 طبيعي / Nature</option>
                                        <option value="religious">🕌 ديني / Religious</option>
                                        <option value="entertainment">🎡 ترفيهي / Entertainment</option>
                                        <option value="cultural">📚 ثقافي / Cultural</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-6">
                                <label class="block text-gray-400 font-bold mb-2">الوصف *</label>
                                <textarea name="description" x-model="attractionForm.description" rows="5" required
                                          class="w-full bg-[#0a0a0a] border border-[#2a2a2a] rounded-xl px-4 py-3 text-white focus:border-[#F5C518] focus:outline-none transition"
                                          placeholder="وصف تفصيلي للمعلم السياحي..."></textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-gray-400 font-bold mb-2">رسوم الدخول (JOD)</label>
                                    <input type="number" step="0.5" name="entry_fee" x-model="attractionForm.entry_fee"
                                           class="w-full bg-[#0a0a0a] border border-[#2a2a2a] rounded-xl px-4 py-3 text-white focus:border-[#F5C518] focus:outline-none transition"
                                           placeholder="مثال: 5">
                                </div>
                                <div>
                                    <label class="block text-gray-400 font-bold mb-2">رابط ويكيبيديا (اختياري)</label>
                                    <input type="url" name="wiki_title" x-model="attractionForm.wiki_title"
                                           class="w-full bg-[#0a0a0a] border border-[#2a2a2a] rounded-xl px-4 py-3 text-white focus:border-[#F5C518] focus:outline-none transition"
                                           placeholder="https://en.wikipedia.org/wiki/...">
                                </div>
                            </div>

                            <div class="mb-6">
                                <label class="block text-gray-400 font-bold mb-2">صورة المعلم</label>
                                <input type="file" name="image" accept="image/*" @change="handleAttractionImage"
                                       class="w-full bg-[#0a0a0a] border border-[#2a2a2a] rounded-xl px-4 py-3 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#F5C518] file:text-black hover:file:bg-[#D4AF37]">
                                <p class="text-gray-500 text-xs mt-2">PNG, JPG, GIF (Max 2MB)</p>
                                <div x-show="attractionImagePreview" class="mt-3">
                                    <img :src="attractionImagePreview" class="h-32 w-auto rounded-lg object-cover">
                                </div>
                            </div>

                            <div class="flex gap-4 pt-4">
                                <button type="submit" :disabled="isSubmittingAttraction"
                                        class="flex-1 py-4 bg-gradient-to-r from-[#F5C518] to-[#D4AF37] text-black rounded-xl font-black text-lg hover:shadow-xl transition-all transform hover:scale-105 disabled:opacity-50">
                                    <span x-show="!isSubmittingAttraction">✨ حفظ المعلم السياحي ✨</span>
                                    <span x-show="isSubmittingAttraction" class="flex items-center justify-center gap-2">
                                        <svg class="animate-spin h-5 w-5" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        جاري الحفظ...
                                    </span>
                                </button>
                                <button type="button" @click="resetAttractionForm"
                                        class="px-6 py-4 bg-white/5 border border-[#2a2a2a] text-gray-400 rounded-xl font-bold hover:text-white hover:border-[#F5C518] transition">
                                    إعادة تعيين
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="fixed bottom-8 ltr:right-8 rtl:left-8 z-[9999] flex flex-col gap-4 pointer-events-none" id="toast-container"></div>
</div>

<script>
    function adminDashboard() {
        return {
            language: localStorage.getItem('wayn_lang') || 'ar',
            activeTab: 'overview',
            sidebarOpen: false,
            isSubmittingAttraction: false,
            attractionForm: {
                name: '',
                name_ar: '',
                city_id: '',
                description: '',
                type: 'historical',
                entry_fee: '',
                wiki_title: '',
                image: null
            },
            attractionImagePreview: null,

            init() {
                this.$watch('language', val => {
                    localStorage.setItem('wayn_lang', val);
                    document.documentElement.dir = val === 'ar' ? 'rtl' : 'ltr';
                });
            },

            toggleLang() {
                this.language = this.language === 'ar' ? 'en' : 'ar';
            },

            handleAttractionImage(event) {
                const file = event.target.files[0];
                if (file) {
                    this.attractionForm.image = file;
                    const reader = new FileReader();
                    reader.onload = (e) => { this.attractionImagePreview = e.target.result; };
                    reader.readAsDataURL(file);
                } else {
                    this.attractionForm.image = null;
                    this.attractionImagePreview = null;
                }
            },

            resetAttractionForm() {
                this.attractionForm = {
                    name: '',
                    name_ar: '',
                    city_id: '',
                    description: '',
                    type: 'historical',
                    entry_fee: '',
                    wiki_title: '',
                    image: null
                };
                this.attractionImagePreview = null;
                const fileInput = document.querySelector('input[name="image"]');
                if (fileInput) fileInput.value = '';
            },

            submitAttraction() {
                this.isSubmittingAttraction = true;
                
                const formData = new FormData();
                formData.append('name', this.attractionForm.name);
                formData.append('name_ar', this.attractionForm.name_ar);
                formData.append('city_id', this.attractionForm.city_id);
                formData.append('description', this.attractionForm.description);
                formData.append('type', this.attractionForm.type);
                if (this.attractionForm.entry_fee) formData.append('entry_fee', this.attractionForm.entry_fee);
                if (this.attractionForm.wiki_title) formData.append('wiki_title', this.attractionForm.wiki_title);
                if (this.attractionForm.image) formData.append('image', this.attractionForm.image);

                fetch('/admin/attraction/store', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        this.showToastGlobal(data.message, 'success');
                        this.resetAttractionForm();
                        setTimeout(() => {
                            this.activeTab = 'attractions';
                        }, 2000);
                    } else {
                        this.showToastGlobal(data.message || 'حدث خطأ أثناء الإضافة', 'error');
                    }
                    this.isSubmittingAttraction = false;
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.showToastGlobal('⚠️ حدث خطأ أثناء إضافة المعلم', 'error');
                    this.isSubmittingAttraction = false;
                });
            },

            showToastGlobal(message, type) {
                const container = document.getElementById('toast-container');
                if (!container) return;
                
                const toast = document.createElement('div');
                const bgColor = type === 'success' ? 'bg-emerald-600' : 'bg-red-600';
                toast.className = `${bgColor} text-white px-6 py-4 rounded-xl shadow-2xl font-bold transform translate-y-10 opacity-0 transition-all duration-500 pointer-events-auto`;
                toast.innerHTML = message;
                container.appendChild(toast);

                requestAnimationFrame(() => {
                    toast.classList.remove('translate-y-10', 'opacity-0');
                });

                setTimeout(() => {
                    toast.classList.add('translate-y-10', 'opacity-0');
                    setTimeout(() => toast.remove(), 500);
                }, 3000);
            },

            showToast(message, type) {
                this.showToastGlobal(message, type);
            }
        }
    }

    // تعريف الدوال العامة في النطاق العام (window) للوصول إليها من onclick
    window.processRestaurant = function(id, action) {
        const url = action === 'approve' ? `/admin/restaurant/${id}/approve` : `/admin/restaurant/${id}/reject`;
        processRequestGlobal(id, url, 'restaurant');
    };

    window.processHotel = function(id, action) {
        const url = action === 'approve' ? `/admin/hotel/${id}/approve` : `/admin/hotel/${id}/reject`;
        processRequestGlobal(id, url, 'hotel');
    };

    window.processBusiness = function(id, action) {
        const url = action === 'approve' ? `/admin/business/${id}/approve` : `/admin/business/${id}/reject`;
        processRequestGlobal(id, url, 'business');
    };

    window.processGuide = function(id, action) {
        const url = action === 'approve' ? `/admin/guide/${id}/approve` : `/admin/guide/${id}/reject`;
        processRequestGlobal(id, url, 'guide');
    };

    window.processAttraction = function(id, action) {
        const url = action === 'approve' ? `/admin/attraction/${id}/approve` : `/admin/attraction/${id}/reject`;
        processRequestGlobal(id, url, 'attraction');
    };

    window.processHiddenGem = function(id, action) {
        const url = action === 'approve' ? `/admin/hidden-gem/${id}/approve` : `/admin/hidden-gem/${id}/reject`;
        processRequestGlobal(id, url, 'gem');
    };

    function processRequestGlobal(id, url, type) {
        const el = document.getElementById(`${type}-${id}`);
        if (el) {
            el.style.opacity = '0.5';
            el.style.pointerEvents = 'none';
        }

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (el) {
                    el.style.transform = 'scale(0.9) translateY(-20px)';
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 500);
                }
                showToastGlobalFunction(data.message, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToastGlobalFunction(data.message, 'error');
                if (el) {
                    el.style.opacity = '1';
                    el.style.pointerEvents = 'auto';
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToastGlobalFunction('⚠️ حدث خطأ أثناء معالجة الطلب', 'error');
            if (el) {
                el.style.opacity = '1';
                el.style.pointerEvents = 'auto';
            }
        });
    }

    function showToastGlobalFunction(message, type) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        
        const toast = document.createElement('div');
        const bgColor = type === 'success' ? 'bg-emerald-600' : 'bg-red-600';
        toast.className = `${bgColor} text-white px-6 py-4 rounded-xl shadow-2xl font-bold transform translate-y-10 opacity-0 transition-all duration-500 pointer-events-auto`;
        toast.innerHTML = message;
        container.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-10', 'opacity-0');
        });

        setTimeout(() => {
            toast.classList.add('translate-y-10', 'opacity-0');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }
</script>
@endsection