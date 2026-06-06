@php
    use App\Models\City;
    use App\Models\HiddenGem;
    use App\Models\DailyOffer;
    
    $user = Auth::user();
    $cities = City::all();
    
    // جلب الأماكن التي أضافها المستخدم
    $myGems = HiddenGem::with('city')
        ->where('user_id', $user->id)
        ->latest()
        ->get();
    
    // حساب نقاط الولاء
    $localPoints = $myGems->where('status', 'approved')->count() * 50;
    $badgeLevel = $localPoints >= 200 ? 'سفير سياحي' : ($localPoints >= 50 ? 'دليل محلي' : 'ابن البلد');
    
    // جلب العروض المتاحة
    $liveDeals = DailyOffer::where('is_active', true)->latest()->take(6)->get();
@endphp

@extends('layouts.dashboard')

@section('content')
<div class="theme-local flex h-screen w-full bg-[#0a0c0a] text-[#f5f0e6] font-sans overflow-hidden transition-colors duration-500"
     style="--dynamic-primary: #556B2F; --dynamic-glow: rgba(85, 107, 47, 0.4);"
     x-data="localCitizenDashboard()"
     :dir="language === 'ar' ? 'rtl' : 'ltr'">

    <aside class="w-72 bg-[#121411] border-r border-[#242b20] flex-shrink-0 hidden md:flex flex-col z-[60] transition-all duration-300 shadow-[4px_0_30px_var(--dynamic-glow)]"
           :class="{'block absolute inset-y-0 left-0': sidebarOpen, 'hidden': !sidebarOpen}">

        <div class="p-6 border-b border-[#242b20] flex justify-between items-center bg-gradient-to-b from-[#556B2F]/10 to-transparent">
             <a href="/" class="flex items-center gap-3 no-underline group">
                <div class="p-2 bg-gradient-to-br from-[#556B2F] to-[#8FBC8F] rounded-xl shadow-[0_0_20px_var(--dynamic-glow)] transform group-hover:-rotate-6 transition-transform duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <span class="block text-2xl font-black font-serif text-transparent bg-clip-text bg-gradient-to-r from-[#8FBC8F] to-[#556B2F] tracking-wider">Wayn Local</span>
                    <span class="block text-xs text-[#8FBC8F] font-bold uppercase tracking-widest" x-text="language === 'ar' ? 'ابن البلد' : 'Local Citizen'"></span>
                </div>
             </a>
             <button @click="sidebarOpen = false" class="md:hidden text-gray-400 hover:text-[#8FBC8F] bg-transparent border-none cursor-pointer">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
             </button>
        </div>

        <nav class="flex-1 p-5 space-y-3 overflow-y-auto">
            <p class="text-xs font-bold text-[#8FBC8F]/70 uppercase tracking-widest mb-4 px-2" x-text="language === 'ar' ? 'القائمة الرئيسية' : 'Main Menu'"></p>

            <button @click="activeTab = 'deals'"
                    class="w-full flex items-center justify-between p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer ltr:text-left rtl:text-right group"
                    :class="activeTab === 'deals' ? 'bg-gradient-to-r from-[#556B2F]/20 to-transparent border-[#556B2F]/50 text-[#8FBC8F] shadow-[0_0_15px_var(--dynamic-glow)] translate-x-1' : 'text-gray-400 hover:bg-[#1a1e18] hover:text-white bg-transparent'">
                <div class="flex items-center gap-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                    <span x-text="language === 'ar' ? 'عروض الفزعة' : 'Local Deals'"></span>
                </div>
                <span class="bg-[#556B2F] text-white text-xs font-black px-2 py-0.5 rounded-full shadow-md">{{ $liveDeals->count() }}</span>
            </button>

            <button @click="activeTab = 'submit_gem'"
                    class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer ltr:text-left rtl:text-right group"
                    :class="activeTab === 'submit_gem' ? 'bg-gradient-to-r from-[#556B2F]/20 to-transparent border-[#556B2F]/50 text-[#8FBC8F] shadow-[0_0_15px_var(--dynamic-glow)] translate-x-1' : 'text-gray-400 hover:bg-[#1a1e18] hover:text-white bg-transparent'">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"></path></svg>
                <span x-text="language === 'ar' ? 'دلينا على مكان حلو' : 'Share a Gem'"></span>
            </button>

            <button @click="activeTab = 'contributions'"
                    class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer ltr:text-left rtl:text-right group"
                    :class="activeTab === 'contributions' ? 'bg-gradient-to-r from-[#556B2F]/20 to-transparent border-[#556B2F]/50 text-[#8FBC8F] shadow-[0_0_15px_var(--dynamic-glow)] translate-x-1' : 'text-gray-400 hover:bg-[#1a1e18] hover:text-white bg-transparent'">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span x-text="language === 'ar' ? 'مساهماتي' : 'My Contributions'"></span>
            </button>
        </nav>

        <div class="p-6 border-t border-[#242b20] bg-gradient-to-t from-[#0a0c0a] to-transparent space-y-3">
            <a href="/" class="flex items-center justify-center gap-3 px-4 py-3 rounded-xl border border-[#242b20] text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-[#556B2F] hover:to-[#8FBC8F] transition-all no-underline font-bold shadow-sm">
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

    <div x-show="sidebarOpen" class="fixed inset-0 bg-black/90 z-30 md:hidden backdrop-blur-sm" x-transition.opacity @click="sidebarOpen = false" style="display: none;"></div>

    <div class="flex-1 flex flex-col h-screen overflow-hidden relative bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjEiIGZpbGw9InJnYmEoODUsMTA3LDQ3LDAuMDUpIi8+PC9zdmc+')]">

        <header class="h-24 bg-[#0a0c0a]/90 backdrop-blur-xl border-b border-[#242b20] flex items-center justify-between px-6 lg:px-10 z-50 sticky top-0 shadow-lg">
             <div class="flex items-center gap-4">
                 <button @click="sidebarOpen = true" class="md:hidden p-2 text-gray-400 hover:text-[#8FBC8F] rounded-lg border-none bg-transparent cursor-pointer">
                     <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                 </button>
                 <h2 class="text-3xl font-black text-white hidden sm:block">
                     <span x-text="language === 'ar' ? 'يا هلا بـ ' : 'Welcome, '"></span>
                     <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#8FBC8F] to-[#556B2F]">{{ $user->name }}</span> 🇯🇴
                 </h2>
             </div>
             <div class="flex items-center gap-4 sm:gap-6">
                <div class="hidden md:flex items-center gap-3 bg-[#121411] px-4 py-2 rounded-2xl border border-[#242b20] shadow-inner">
                    <div class="w-8 h-8 rounded-full bg-[#556B2F]/20 flex items-center justify-center text-[#8FBC8F] border border-[#556B2F]/50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                    </div>
                    <div class="flex flex-col text-right rtl:text-left">
                        <span class="text-xs text-gray-500 font-bold uppercase" x-text="language === 'ar' ? 'نقاط الانتماء' : 'Loyalty Points'"></span>
                        <span class="text-sm font-black text-white">{{ $localPoints }} <span class="text-[#8FBC8F] text-xs">Pts</span></span>
                    </div>
                </div>

                <button @click="toggleLang()" class="flex items-center justify-center w-12 h-12 rounded-2xl border border-[#242b20] bg-[#121411] hover:border-[#556B2F] hover:shadow-[0_0_15px_var(--dynamic-glow)] transition-all text-sm font-bold text-gray-300 cursor-pointer">
                    <span x-show="language === 'en'" class="font-arabic text-lg">ع</span>
                    <span x-show="language === 'ar'" class="text-lg">EN</span>
                </button>

                <div x-data="{ profileOpen: false }" class="relative">
                    <button @click="profileOpen = !profileOpen" class="flex items-center gap-3 focus:outline-none bg-[#121411] border border-[#242b20] px-2 py-1.5 rounded-2xl hover:border-[#556B2F] transition-colors cursor-pointer shadow-lg group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#556B2F] to-[#2E3B19] flex items-center justify-center text-white font-black text-xl shadow-inner group-hover:scale-105 transition-transform">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div class="hidden md:block ltr:text-left rtl:text-right pr-2 ltr:pr-0 ltr:pl-2">
                            <div class="text-sm font-bold text-white">{{ $user->name }}</div>
                            <div class="text-xs text-[#8FBC8F] mt-0.5">{{ $badgeLevel }}</div>
                        </div>
                        <svg class="w-4 h-4 text-gray-500 group-hover:text-[#8FBC8F] mr-2 ltr:mr-0 ltr:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="profileOpen" @click.away="profileOpen = false" class="absolute top-full mt-3 ltr:right-0 rtl:left-0 w-56 bg-[#121411] rounded-2xl border border-[#242b20] shadow-[0_15px_50px_rgba(0,0,0,0.9)] py-3 z-50 overflow-hidden" x-transition style="display: none;">
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-5 py-3 text-red-500 hover:bg-red-500/10 transition-colors font-bold text-sm bg-transparent border-none cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                <span x-text="language === 'ar' ? 'تسجيل خروج' : 'Sign Out'"></span>
                            </button>
                        </form>
                    </div>
                </div>
             </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 md:p-10 relative bg-transparent z-10">

            <!-- Deals Tab -->
            <div x-show="activeTab === 'deals'" x-transition:enter="transition ease-out duration-500 delay-100" x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
                <div class="mb-10">
                    <h1 class="text-4xl font-black font-serif text-white mb-2" x-text="language === 'ar' ? 'عروض الفزعة 🔥' : 'Local Deals 🔥'"></h1>
                    <p class="text-gray-400 text-lg" x-text="language === 'ar' ? 'لأنك ابن البلد، الدلال كله لك. خصومات مخصصة للأردنيين.' : 'Exclusive discounts for our locals.'"></p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    @forelse($liveDeals as $deal)
                    <div class="bg-[#121411] border border-[#242b20] rounded-[2rem] overflow-hidden shadow-2xl hover:border-[#556B2F]/50 transition-all duration-500 group flex flex-col">
                        <div class="h-56 relative overflow-hidden bg-[#1a1e18]">
                            <img src="{{ $deal->image_url ?? 'https://via.placeholder.com/800x500/1a1e18/8FBC8F?text=' . urlencode($deal->name) }}"
                                 class="w-full h-full object-cover"
                                 alt="{{ $deal->name }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#121411] via-transparent to-transparent"></div>
                            <div class="absolute top-6 ltr:right-6 rtl:left-6 bg-[#556B2F] text-white font-black px-4 py-2 rounded-xl shadow-2xl">
                                {{ $deal->discount ?? '20' }}% OFF
                            </div>
                        </div>
                        <div class="p-8 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-2xl font-black text-white mb-2 group-hover:text-[#8FBC8F] transition-colors">{{ $deal->name }}</h3>
                                <p class="text-gray-400 text-sm line-clamp-3 mb-6">{{ $deal->description ?? 'عرض مميز لابن البلد' }}</p>
                            </div>
                            <button @click="showToast(language==='ar'?'✅ تم تفعيل الكود! استخدم هويتك الشخصية عند الدفع.':'✅ Code activated! Show ID at checkout.')" class="w-full bg-[#1a1e18] hover:bg-[#556B2F] border border-[#242b20] hover:border-transparent text-[#8FBC8F] hover:text-white py-5 rounded-2xl font-black transition-all cursor-pointer shadow-lg">
                                <span x-text="language === 'ar' ? 'استخدم الفزعة' : 'Claim Now'"></span>
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full p-20 text-center bg-[#121411] rounded-[2rem] border border-[#242b20]">
                         <p class="text-gray-500 font-black text-xl" x-text="language === 'ar' ? 'لا توجد عروض حالياً' : 'No active deals right now'"></p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Submit Gem Tab -->
            <div x-show="activeTab === 'submit_gem'" x-transition:enter="transition ease-out duration-500 delay-100" x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
                <div class="mb-10 text-center max-w-2xl mx-auto">
                    <div class="w-24 h-24 bg-gradient-to-br from-[#556B2F] to-[#2E3B19] rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl rotate-12">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path></svg>
                    </div>
                    <h2 class="text-4xl font-black text-white mb-4" x-text="language === 'ar' ? 'اكتشافات مخفية' : 'Hidden Gems'"></h2>
                    <p class="text-gray-400 text-lg" x-text="language === 'ar' ? 'شاركنا أماكن سياحية جديدة ومخفية وساعد السياح يعيشوا تجربة الأردن الحقيقية، واكسب نقاط انتماء.' : 'Share undiscovered spots and help tourists experience the real Jordan while earning loyalty points.'"></p>
                </div>

                <div class="bg-[#121411] border border-[#242b20] p-10 md:p-16 rounded-[2.5rem] shadow-2xl max-w-5xl mx-auto relative overflow-hidden">
                    <form @submit.prevent="submitGem" enctype="multipart/form-data" class="space-y-10">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <div class="space-y-3">
                                <label class="text-gray-400 font-black uppercase text-xs tracking-widest">Name (English)</label>
                                <input type="text" name="name" x-model="form.name" required class="w-full bg-[#0a0c0a] border border-white/5 text-white rounded-2xl px-6 py-5 focus:outline-none focus:border-[#556B2F] transition-all font-bold" placeholder="e.g. Dana Sunset View">
                            </div>
                            <div class="space-y-3">
                                <label class="text-gray-400 font-black uppercase text-xs tracking-widest" x-text="language === 'ar' ? 'الاسم (بالعربي)' : 'Name (Arabic)'"></label>
                                <input type="text" name="name_ar" x-model="form.name_ar" required class="w-full bg-[#0a0c0a] border border-white/5 text-white rounded-2xl px-6 py-5 focus:outline-none focus:border-[#556B2F] transition-all font-bold text-right" placeholder="مثال: مطل الغروب في ضانا">
                            </div>
                        </div>

                     <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-3">
                            <label class="text-gray-400 font-black uppercase text-xs tracking-widest" x-text="language === 'ar' ? 'المدينة' : 'City'"></label>
                            <select name="city_id" x-model="form.city_id" required class="w-full bg-[#0a0c0a] border border-white/5 text-white rounded-2xl px-6 py-5 focus:outline-none focus:border-[#556B2F] transition-all font-bold appearance-none cursor-pointer">
                                <option value="">اختر المدينة</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}">{{ $city->name }} - {{ $city->name_ar }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-3">
                            <label class="text-gray-400 font-black uppercase text-xs tracking-widest" x-text="language === 'ar' ? 'صورة المكان (اختياري)' : 'Place Image (Optional)'"></label>
                            <input type="file" name="image" accept="image/*" class="w-full bg-[#0a0c0a] border border-white/5 text-white rounded-2xl px-6 py-5 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#556B2F] file:text-white hover:file:bg-[#8FBC8F]">
                            <p class="text-gray-500 text-xs mt-1">PNG, JPG, GIF (Max 2MB)</p>
                        </div>
                    </div>

                        <div class="space-y-3">
                            <label class="text-gray-400 font-black uppercase text-xs tracking-widest" x-text="language === 'ar' ? 'ليش هالمكان مميز؟' : 'Why is it special?'"></label>
                            <textarea name="description" x-model="form.description" rows="4" required class="w-full bg-[#0a0c0a] border border-white/5 text-white rounded-2xl px-6 py-5 focus:outline-none focus:border-[#556B2F] transition-all font-bold" :placeholder="language === 'ar' ? 'احكيلنا عن الأجواء، كيف نوصله، وأفضل وقت للزيارة...' : 'Mention the vibe, access, and best time to visit...'"></textarea>
                        </div>

                        <button type="submit" :disabled="isSubmitting" class="w-full bg-[#556B2F] hover:bg-[#8FBC8F] text-white py-6 rounded-2xl font-black text-xl transition-all shadow-2xl flex justify-center items-center gap-4 border-none cursor-pointer disabled:opacity-50">
                            <span x-show="!isSubmitting" x-text="language === 'ar' ? 'إرسال المكتشف للإدارة' : 'Submit Gem to Admins'"></span>
                            <span x-show="isSubmitting" class="flex items-center gap-2">
                                <span x-text="language === 'ar' ? 'جاري الإرسال...' : 'Processing...'"></span>
                                <svg class="animate-spin h-5 w-5" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- My Contributions Tab -->
            <div x-show="activeTab === 'contributions'" x-transition:enter="transition ease-out duration-500 delay-100" x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
                 <div class="mb-10">
                    <h2 class="text-4xl font-black text-white mb-2" x-text="language === 'ar' ? 'مساهماتي' : 'My Contributions'"></h2>
                    <p class="text-gray-400 text-lg" x-text="language === 'ar' ? 'تابع الأماكن اللي اكتشفتها ونقاطك اللي كسبتها.' : 'Track your approved gems and points.'"></p>
                </div>

                <div class="bg-[#121411] border border-[#242b20] rounded-[2rem] shadow-2xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left rtl:text-right border-collapse min-w-[600px]">
                            <thead>
                                <tr class="border-b border-white/5 bg-white/5 text-gray-500 text-xs font-black uppercase tracking-widest">
                                    <th class="p-8" x-text="language === 'ar' ? 'الصورة' : 'Image'"></th>
                                    <th class="p-8" x-text="language === 'ar' ? 'المعلم' : 'Attraction'"></th>
                                    <th class="p-8" x-text="language === 'ar' ? 'المدينة' : 'City'"></th>
                                    <th class="p-8" x-text="language === 'ar' ? 'الحالة' : 'Status'"></th>
                                    <th class="p-8" x-text="language === 'ar' ? 'التاريخ' : 'Date'"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @forelse($myGems as $gem)
                                <tr class="hover:bg-white/5 transition-colors group">
                                    <td class="p-8">
                                        <div class="w-16 h-16 rounded-xl overflow-hidden bg-[#1a1e18]">
                                            <img src="{{ $gem->image_url ?? 'https://via.placeholder.com/100x100/1a1e18/8FBC8F?text=📍' }}" 
                                                 class="w-full h-full object-cover"
                                                 alt="{{ $gem->name }}">
                                        </div>
                                    </td>
                                    <td class="p-8">
                                        <span class="font-black text-white text-lg block group-hover:text-[#8FBC8F] transition-colors">{{ $gem->name }}</span>
                                        <span class="text-gray-500 text-sm">{{ $gem->name_ar }}</span>
                                        <p class="text-gray-500 text-xs mt-1 max-w-xs">{{ Str::limit($gem->description, 60) }}</p>
                                    </td>
                                    <td class="p-8 text-gray-400 font-bold">{{ $gem->city->name ?? 'N/A' }}</td>
                                   <td class="p-8">
                                    @if($gem->status === 'approved')
                                        <span class="px-4 py-2 bg-emerald-500/10 text-emerald-400 text-xs font-black rounded-xl border border-emerald-500/20 uppercase tracking-widest">✅ موافق عليه</span>
                                    @elseif($gem->status === 'rejected')
                                        <span class="px-4 py-2 bg-red-500/10 text-red-400 text-xs font-black rounded-xl border border-red-500/20 uppercase tracking-widest">❌ مرفوض</span>
                                    @else
                                        <span class="px-4 py-2 bg-yellow-500/10 text-yellow-500 text-xs font-black rounded-xl border border-yellow-500/20 uppercase tracking-widest">⏳ قيد المراجعة</span>
                                    @endif
                                </td>
                                    <td class="p-8 text-gray-500 text-sm">{{ $gem->created_at->format('Y/m/d') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="p-24 text-center">
                                        <div class="text-6xl mb-4">🏝️</div>
                                        <p class="text-gray-500 font-black text-xl" x-text="language === 'ar' ? 'لا يوجد مساهمات حتى الآن، شاركنا سحر الأردن!' : 'No contributions yet. Start sharing the magic!'"></p>
                                        <button @click="activeTab = 'submit_gem'" class="mt-6 px-6 py-3 bg-[#556B2F] text-white rounded-xl font-bold hover:bg-[#8FBC8F] transition">
                                            <span x-text="language === 'ar' ? '+ أضف مكان جديد' : '+ Add New Place'"></span>
                                        </button>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="fixed bottom-8 ltr:right-8 rtl:left-8 z-[9999] flex flex-col gap-4 pointer-events-none" id="toast-container"></div>
</div>

<script>
    function localCitizenDashboard() {
        return {
            language: localStorage.getItem('wayn_lang') || 'ar',
            activeTab: 'deals',
            sidebarOpen: false,
            isSubmitting: false,
            form: {
                name: '',
                name_ar: '',
                city_id: '',
                description: ''
            },

            init() {
                this.$watch('language', val => {
                    localStorage.setItem('wayn_lang', val);
                    document.documentElement.dir = val === 'ar' ? 'rtl' : 'ltr';
                });
            },

            toggleLang() { 
                this.language = this.language === 'ar' ? 'en' : 'ar'; 
            },

            submitGem() {
    this.isSubmitting = true;
    
    // جمع البيانات من النموذج
    const formData = new FormData();
    formData.append('name', this.form.name);
    formData.append('name_ar', this.form.name_ar);
    formData.append('city_id', this.form.city_id);
    formData.append('description', this.form.description);
    
    // إضافة الصورة إذا وجدت
    const imageInput = document.querySelector('input[name="image"]');
    if (imageInput && imageInput.files[0]) {
        formData.append('image', imageInput.files[0]);
    }
    
    fetch('{{ route("local.hidden-gems.store") }}', {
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
            this.showToast(this.language === 'ar' ? '🌟 تم إرسال المكتشف بنجاح! شكراً لفزعتك.' : '🌟 Gem submitted! Thanks for your contribution.', 'bg-[#556B2F] text-white border-none');
            this.form = { name: '', name_ar: '', city_id: '', description: '' };
            // إعادة تعيين حقل الصورة
            if (imageInput) imageInput.value = '';
            setTimeout(() => {
                this.activeTab = 'contributions';
                window.location.reload();
            }, 2000);
        } else {
            this.showToast(data.message || '⚠️ حدث خطأ أثناء الإرسال', 'bg-red-600 text-white border-none');
        }
        this.isSubmitting = false;
    })
    .catch(error => {
        console.error('Error:', error);
        this.showToast('⚠️ حدث خطأ أثناء الإرسال', 'bg-red-600 text-white border-none');
        this.isSubmitting = false;
    });
},

            showToast(message, colorClass = 'bg-[#121411] border-[#556B2F] text-white') {
                const container = document.getElementById('toast-container');
                const toast = document.createElement('div');
                toast.className = `${colorClass} px-8 py-5 rounded-[2rem] shadow-2xl font-black flex items-center gap-4 transform translate-y-10 opacity-0 transition-all duration-500 border z-[100] backdrop-blur-xl pointer-events-auto`;
                toast.innerHTML = `<span class='text-2xl font-serif'>✦</span> <span class='text-lg'>${message}</span>`;
                container.appendChild(toast);

                requestAnimationFrame(() => {
                    toast.classList.remove('translate-y-10', 'opacity-0');
                });

                setTimeout(() => {
                    toast.classList.add('translate-y-10', 'opacity-0', 'scale-90');
                    setTimeout(() => toast.remove(), 500);
                }, 4000);
            }
        }
    }
</script>

<style>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection