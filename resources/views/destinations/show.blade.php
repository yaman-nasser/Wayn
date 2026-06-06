<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr" x-data="destinationPage()">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $city->name }} | {{ config('app.name', 'Wayn?') }} | Authentic Jordan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700;900&family=Lato:wght@300;400;700;900&family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html[dir="rtl"] { font-family: 'Tajawal', sans-serif; }
        html[dir="ltr"] { font-family: 'Lato', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        html[dir="rtl"] .font-serif { font-family: 'Tajawal', sans-serif; font-weight: 900; }

        [x-cloak] { display: none !important; }

        body {
            background-color: #140b08;
            color: #F9FAFB;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        .bg-grid {
            position: fixed;
            inset: 0;
            background-image: linear-gradient(to right, rgba(193,117,81,0.03) 1px, transparent 1px), linear-gradient(to bottom, rgba(193,117,81,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: -1;
            pointer-events: none;
        }

        .glow-blob {
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(193, 117, 81, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
            transition: top 0.2s ease, left 0.2s ease;
        }

        .glass-card {
            background: rgba(30, 20, 15, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(193, 117, 81, 0.15);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
        }

        .text-gradient-brown {
            background: linear-gradient(135deg, #c17551, #8E3D1D);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Dropdown styles */
        .cities-dropdown { position: relative; }
        .cities-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 0.5rem;
            background: #12141a;
            border: 1px solid #374151;
            border-radius: 0.75rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
            min-width: 220px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.2s ease;
            z-index: 50;
        }
        .cities-dropdown:hover .cities-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .dropdown-item {
            display: block;
            padding: 0.75rem 1.25rem;
            color: #9ca3af;
            transition: all 0.2s ease;
            text-decoration: none;
        }
        .dropdown-item:hover {
            background-color: #1f2937;
            color: #c17551;
        }

        /* Card hover effect */
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover {
            transform: translateY(-5px);
            border-color: #c17551 !important;
        }

        /* Section Tabs */
        .section-tabs {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }
        .section-tab {
            padding: 0.5rem 1.5rem;
            border-radius: 2rem;
            background: rgba(30, 20, 15, 0.4);
            border: 1px solid rgba(193, 117, 81, 0.3);
            color: #9ca3af;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .section-tab:hover, .section-tab.active {
            background: rgba(193, 117, 81, 0.2);
            border-color: #c17551;
            color: #c17551;
        }

        /* Gem badge */
        .gem-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(135deg, #c17551, #8E3D1D);
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            z-index: 10;
        }

        /* Scroll Reveal Animation */
        [data-aos] {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }
        [data-aos].aos-animate {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body @mousemove="updateGlow($event)">

    <div class="bg-grid"></div>
    <div class="glow-blob" :style="`top: ${mouseY}px; left: ${mouseX}px; transform: translate(-50%, -50%);`"></div>

    <!-- Navbar -->
    <header class="fixed top-0 w-full z-50 transition-all duration-500 mt-[6px]" :class="scrolled ? 'bg-[#140b08]/90 backdrop-blur-xl border-b border-[#3a251c] py-3' : 'bg-transparent py-5'">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 flex justify-between items-center">
            <a href="{{ url('/') }}" class="flex items-center gap-3 cursor-pointer group no-underline">
                <div class="w-12 h-12 relative flex-shrink-0">
                    <svg viewBox="0 0 100 100" class="w-full h-full drop-shadow-[0_0_15px_rgba(193,117,81,0.4)] group-hover:rotate-90 transition-transform duration-700 ease-out">
                        <defs><linearGradient id="brownGrad" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#c17551" /><stop offset="100%" stop-color="#8E3D1D" /></linearGradient></defs>
                        <circle cx="50" cy="50" r="45" fill="none" stroke="url(#brownGrad)" stroke-width="2" opacity="0.3" stroke-dasharray="4 4" class="animate-[spin_10s_linear_infinite]"/>
                        <polygon points="50,10 58,42 50,50 42,42" fill="url(#brownGrad)"/>
                        <polygon points="50,90 58,58 50,50 42,58" fill="url(#brownGrad)" opacity="0.6"/>
                        <polygon points="90,50 58,58 50,50 58,42" fill="url(#brownGrad)"/>
                        <polygon points="10,50 42,58 50,50 42,42" fill="url(#brownGrad)" opacity="0.6"/>
                        <circle cx="50" cy="50" r="6" fill="#140b08" stroke="url(#brownGrad)" stroke-width="2"/>
                    </svg>
                </div>
                <div><div class="font-serif text-2xl font-black text-gradient-brown tracking-tight">Wayn?</div></div>
            </a>

            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ url('/#modes') }}" class="text-sm font-bold text-gray-300 hover:text-[#c17551] transition-colors no-underline">التجارب</a>
                <a href="{{ url('/#planner') }}" class="text-sm font-bold text-gray-300 hover:text-[#c17551] transition-colors no-underline">مخطط الذكاء الاصطناعي</a>
                <a href="{{ url('/#currency') }}" class="text-sm font-bold text-gray-300 hover:text-[#c17551] transition-colors no-underline">العملات</a>

                <!-- Cities Dropdown -->
                <div class="cities-dropdown">
                    <button class="text-sm font-bold text-gray-300 hover:text-[#c17551] transition-colors border-none bg-transparent cursor-pointer inline-flex items-center gap-1">
                        <span x-text="language === 'ar' ? 'المحافظات' : 'Cities'"></span>
                        <svg class="w-4 h-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    </button>
                    <div class="cities-dropdown-menu">
                        @php $citiesList = \App\Models\City::all(); @endphp
                        @if(isset($citiesList) && $citiesList->count() > 0)
                            @foreach($citiesList as $cityItem)
                                <a href="{{ route('destinations.show', $cityItem->id) }}" class="dropdown-item">
                                    <div class="flex items-center gap-3"><span>📍</span><span>{{ $cityItem->name }}</span></div>
                                </a>
                            @endforeach
                        @else
                            <div class="px-5 py-3 text-gray-500 text-sm">لا توجد مدن</div>
                        @endif
                    </div>
                </div>

                <div class="w-px h-6 bg-[#3a251c]"></div>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-gradient-to-r from-[#c17551] to-[#8E3D1D] text-white px-6 py-2.5 rounded-full font-black hover:shadow-[0_0_20px_rgba(193,117,81,0.4)] hover:-translate-y-0.5 transition-all no-underline">
                            <span x-text="language === 'ar' ? 'لوحة التحكم' : 'Dashboard'"></span>
                        </a>
                    @else
                        <div class="flex items-center gap-4">
                            <a href="{{ route('login') }}" class="text-sm font-bold text-gray-300 hover:text-[#c17551] no-underline" x-text="language === 'ar' ? 'تسجيل الدخول' : 'Sign In'"></a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="border border-[#c17551] text-[#c17551] hover:bg-[#c17551] hover:text-white px-5 py-2 rounded-full font-bold transition-all no-underline" x-text="language === 'ar' ? 'حساب جديد' : 'Sign Up'"></a>
                            @endif
                        </div>
                    @endauth
                @endif

                <button @click="toggleLang()" class="w-10 h-10 rounded-full border border-[#3a251c] bg-[#1f130e]/50 hover:border-[#c17551] text-gray-300 hover:text-[#c17551] flex items-center justify-center font-bold transition-colors cursor-pointer">
                    <span x-show="language === 'en'" class="font-arabic">ع</span>
                    <span x-show="language === 'ar'" class="text-xs">EN</span>
                </button>
            </nav>
        </div>
    </header>

    <main class="pt-32">
        <!-- Hero Section -->
        <section class="relative min-h-[60vh] flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0">
                @php $defaultImage = 'https://images.unsplash.com/photo-1605420025880-48e5bcfa3fcc?w=1920&h=800&fit=crop'; $cityImage = $city->image_url ?? $defaultImage; @endphp
                <img src="{{ $cityImage }}" alt="{{ $city->name }}" onerror="this.src='{{ $defaultImage }}'" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-[#140b08] via-[#140b08]/70 to-transparent"></div>
            </div>
            <div class="relative max-w-7xl mx-auto px-6 lg:px-8 text-center z-10" data-aos="fade-up">
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black font-serif mb-8 leading-tight" style="margin-top: 20%;">
                    <span class="text-gradient-brown">{{ $city->name }}</span><span class="text-white">/</span><span class="text-white">{{ $city->name_ar }}</span>
                </h1>
                <p class="text-lg md:text-xl mt-4 text-gray-300 max-w-3xl mx-auto leading-relaxed" style="margin-bottom: 10%;">{{ $city->description }}</p>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="py-12 relative z-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-wrap justify-center gap-4">
                @php
                    $approvedAttractions = $city->attractions->where('status', 'approved');
                    $approvedHiddenGems = $city->hiddenGems->where('status', 'approved'); // ✅ إضافة الـ Hidden Gems
                    $approvedHotels = $city->hotels->where('status', 'approved');
                    $approvedRestaurants = $city->restaurants->where('status', 'approved');
                    $approvedGuides = $city->guides->where('status', 'approved');
                    $activeOffers = $city->offers->where('is_active', true);
                    
                    // دمج المعالم السياحية والاكتشافات المخفية للإحصائيات
                    $totalPlaces = $approvedAttractions->count() + $approvedHiddenGems->count();
                    
                    $stats = [
                        ['icon' => '🗿', 'label' => 'معالم سياحية واكتشافات', 'count' => $totalPlaces, 'id' => 'attractions'],
                        ['icon' => '🏨', 'label' => 'فنادق', 'count' => $approvedHotels->count(), 'id' => 'hotels'],
                        ['icon' => '🍽️', 'label' => 'مطاعم', 'count' => $approvedRestaurants->count(), 'id' => 'restaurants'],
                        ['icon' => '🧭', 'label' => 'أدلاء سياحيين', 'count' => $approvedGuides->count(), 'id' => 'guides'],
                        ['icon' => '🎁', 'label' => 'عروض حصرية', 'count' => $activeOffers->count(), 'id' => 'offers'],
                    ];
                @endphp
                    
                    @foreach($stats as $index => $stat)
                        <div class="glass-card rounded-2xl p-3 text-center hover:border-[#c17551] transition-all duration-300 card-hover cursor-pointer flex-1 min-w-[100px]"
                             data-aos="fade-up" data-aos-delay="{{ $index * 100 }}"
                             onclick="document.getElementById('section-{{ $stat['id'] }}').scrollIntoView({ behavior: 'smooth' })">
                            <div class="text-2xl mb-1">{{ $stat['icon'] }}</div>
                            <div class="text-xl font-bold text-[#c17551]">{{ $stat['count'] }}</div>
                            <div class="text-gray-400 text-xs">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Section Tabs -->
        <div class="sticky top-24 z-20 bg-[#140b08]/80 backdrop-blur-md py-3 border-b border-[#3a251c]">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
               <div class="section-tabs">
                @if($totalPlaces > 0)
                    <button onclick="scrollToSection('attractions')" class="section-tab">🗿 معالم سياحية واكتشافات</button>
                @endif
                @if($approvedHotels->count() > 0)
                    <button onclick="scrollToSection('hotels')" class="section-tab">🏨 فنادق</button>
                @endif
                @if($approvedRestaurants->count() > 0)
                    <button onclick="scrollToSection('restaurants')" class="section-tab">🍽️ مطاعم</button>
                @endif
                @if($approvedGuides->count() > 0)
                    <button onclick="scrollToSection('guides')" class="section-tab">🧭 أدلاء سياحيين</button>
                @endif
                @if($activeOffers->count() > 0)
                    <button onclick="scrollToSection('offers')" class="section-tab">🎁 عروض حصرية</button>
                @endif
            </div>
            </div>
        </div>

        <!-- Attractions & Hidden Gems Section (مدمجين) -->
        @if($totalPlaces > 0)
        <section id="section-attractions" class="py-16 relative z-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-12" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-black font-serif text-white mb-3">🗿 <span class="text-gradient-brown">معالم سياحية واكتشافات محلية</span></h2>
                    <div class="w-20 h-0.5 bg-gradient-to-r from-[#c17551] to-[#8E3D1D] mx-auto rounded-full"></div>
                    <p class="text-gray-400 mt-2">أماكن سياحية واكتشافات مميزة من المواطنين المحليين</p>
                </div>
                
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- عرض الأماكن السياحية (Attractions) -->
                    @foreach($approvedAttractions as $index => $attraction)
                        <div class="glass-card rounded-2xl overflow-hidden card-hover relative" data-aos="fade-up" data-aos-delay="{{ ($index % 6) * 100 }}">
                            <div class="h-48 overflow-hidden">
                                @php $defaultAttractionImage = 'https://images.unsplash.com/photo-1605420025880-48e5bcfa3fcc?w=800&h=400&fit=crop'; @endphp
                                <img src="{{ $attraction->image_url ?? $defaultAttractionImage }}" alt="{{ $attraction->name }}" onerror="this.src='{{ $defaultAttractionImage }}'" class="w-full h-full object-cover transition-transform duration-700 hover:scale-110">
                            </div>
                            <div class="gem-badge" style="background: linear-gradient(135deg, #c17551, #8E3D1D);">🏛️ معلم سياحي</div>
                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-2"><span class="text-2xl">🏛️</span><h3 class="text-lg font-bold text-white">{{ $attraction->name }}</h3></div>
                                <p class="text-gray-400 text-sm leading-relaxed">{{ Str::limit($attraction->description ?? 'مكان سياحي رائع يستحق الزيارة', 100) }}</p>
                                @if($attraction->entry_fee)<div class="mt-3 flex items-center gap-2 text-[#c17551] text-sm"><span>💰</span><span class="font-bold">{{ $attraction->entry_fee }} دينار - رسوم الدخول</span></div>@endif
                            </div>
                        </div>
                    @endforeach
                    
                    <!-- عرض الاكتشافات المخفية (Hidden Gems) -->
                    @foreach($approvedHiddenGems as $index => $gem)
                        <div class="glass-card rounded-2xl overflow-hidden card-hover relative" data-aos="fade-up" data-aos-delay="{{ ($index % 6) * 100 }}">
                            <div class="h-48 overflow-hidden">
                                @php $defaultGemImage = 'https://images.unsplash.com/photo-1605420025880-48e5bcfa3fcc?w=800&h=400&fit=crop'; @endphp
                                <img src="{{ $gem->image_url ?? $defaultGemImage }}" alt="{{ $gem->name }}" onerror="this.src='{{ $defaultGemImage }}'" class="w-full h-full object-cover transition-transform duration-700 hover:scale-110">
                            </div>
                            <div class="gem-badge" style="background: linear-gradient(135deg, #8E3D1D, #c17551);">💎 اكتشاف محلي</div>
                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-2"><span class="text-2xl">💎</span><h3 class="text-lg font-bold text-white">{{ $gem->name }}</h3></div>
                                <div class="text-sm text-[#c17551] mb-1">{{ $gem->name_ar }}</div>
                                <p class="text-gray-400 text-sm leading-relaxed">{{ Str::limit($gem->description ?? 'مكان مميز اكتشفه أحد المواطنين', 100) }}</p>
                                @if($gem->latitude && $gem->longitude)
                                    <div class="mt-3 flex items-center gap-2 text-gray-500 text-xs">
                                        <span>📍</span>
                                        <span>موقع مميز</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- Hotels Section -->
        @if($approvedHotels->count() > 0)
        <section id="section-hotels" class="py-16 relative z-10 bg-[#0a0605]/40">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-12" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-black font-serif text-white mb-3">🏨 <span class="text-gradient-brown">أفضل الفنادق</span></h2>
                    <div class="w-20 h-0.5 bg-gradient-to-r from-[#c17551] to-[#8E3D1D] mx-auto rounded-full"></div>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($approvedHotels as $index => $hotel)
                        <div class="glass-card rounded-2xl p-5 card-hover" data-aos="fade-up" data-aos-delay="{{ ($index % 6) * 100 }}">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center gap-2"><span class="text-2xl">🏨</span><h3 class="text-lg font-bold text-white">{{ $hotel->hotel_name }}</h3></div>
                                @if($hotel->stars)<div class="flex text-yellow-500 text-xs">{{ str_repeat('⭐', $hotel->stars) }}</div>@endif
                            </div>
                            <p class="text-gray-400 text-sm leading-relaxed mb-3">{{ Str::limit($hotel->description ?? 'فندق ممتاز يقدم خدمات رائعة', 100) }}</p>
                            @if($hotel->address)<div class="flex items-center gap-2 text-gray-500 text-xs"><span>📍</span><span>{{ $hotel->address }}</span></div>@endif
                            @if($hotel->phone)<div class="flex items-center gap-2 text-gray-500 text-xs mt-1"><span>📞</span><span>{{ $hotel->phone }}</span></div>@endif
                            <div class="mt-3 pt-3 border-t border-white/10"><button class="w-full py-2 rounded-lg bg-[#c17551]/10 text-[#c17551] text-sm font-bold hover:bg-[#c17551] hover:text-black transition-all">احجز الآن</button></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- Restaurants Section -->
        @if($approvedRestaurants->count() > 0)
        <section id="section-restaurants" class="py-16 relative z-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-12" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-black font-serif text-white mb-3">🍽️ <span class="text-gradient-brown">أشهر المطاعم</span></h2>
                    <div class="w-20 h-0.5 bg-gradient-to-r from-[#c17551] to-[#8E3D1D] mx-auto rounded-full"></div>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($approvedRestaurants as $index => $restaurant)
                        <div class="glass-card rounded-2xl p-5 card-hover" data-aos="fade-up" data-aos-delay="{{ ($index % 6) * 100 }}">
                            <div class="flex items-center gap-3 mb-3"><div class="text-3xl">🍕</div><div><h3 class="text-lg font-bold text-white">{{ $restaurant->restaurant_name }}</h3><div class="flex text-yellow-500 text-xs mt-1">★★★★★</div></div></div>
                            <p class="text-gray-400 text-sm leading-relaxed">{{ Str::limit($restaurant->description ?? 'مطعم يقدم أشهى الأطباق', 100) }}</p>
                            @if($restaurant->phone)<div class="flex items-center gap-2 text-gray-500 text-xs mt-2"><span>📞</span><span>{{ $restaurant->phone }}</span></div>@endif
                            <div class="mt-3 flex gap-2"><button class="flex-1 py-2 rounded-lg bg-[#c17551] text-black text-sm font-bold hover:shadow-lg transition-all">احجز طاولة</button><button class="px-3 py-2 rounded-lg border border-[#c17551] text-[#c17551] text-sm font-bold hover:bg-[#c17551] hover:text-black transition-all">القائمة</button></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- Guides Section -->
        @if($approvedGuides->count() > 0)
        <section id="section-guides" class="py-16 relative z-10 bg-[#0a0605]/40">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-12" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-black font-serif text-white mb-3">🧭 <span class="text-gradient-brown">الأدلاء السياحيين</span></h2>
                    <div class="w-20 h-0.5 bg-gradient-to-r from-[#c17551] to-[#8E3D1D] mx-auto rounded-full"></div>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($approvedGuides as $index => $guide)
                        <div class="glass-card rounded-2xl p-5 text-center card-hover" data-aos="fade-up" data-aos-delay="{{ ($index % 6) * 100 }}">
                            <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-[#c17551] to-[#8E3D1D] flex items-center justify-center text-2xl font-black text-white">{{ substr($guide->user->name ?? 'د', 0, 1) }}</div>
                            <h3 class="text-lg font-bold text-white mt-3">{{ $guide->user->name ?? 'دليل سياحي' }}</h3>
                            <div class="flex justify-center gap-1 mt-2 flex-wrap">@foreach(explode(',', $guide->languages ?? 'عربي,إنجليزي') as $lang)<span class="text-xs bg-[#c17551]/20 text-[#c17551] px-2 py-0.5 rounded-full">{{ trim($lang) }}</span>@endforeach</div>
                            <p class="text-gray-400 text-xs mt-3 leading-relaxed">{{ Str::limit($guide->bio ?? 'دليل سياحي محترف يقدم جولات ممتازة', 80) }}</p>
                            @if($guide->price_per_day)<div class="mt-2"><span class="text-xl font-bold text-[#c17551]">{{ $guide->price_per_day }}</span><span class="text-gray-400 text-xs"> دينار/اليوم</span></div>@endif
                            <button class="w-full mt-3 py-2 rounded-lg bg-[#c17551]/10 text-[#c17551] text-sm font-bold hover:bg-[#c17551] hover:text-black transition-all">احجز جولة</button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- Offers Section -->
        @if($activeOffers->count() > 0)
        <section id="section-offers" class="py-16 relative z-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-12" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-black font-serif text-white mb-3">🎁 <span class="text-gradient-brown">عروض حصرية</span></h2>
                    <div class="w-20 h-0.5 bg-gradient-to-r from-[#c17551] to-[#8E3D1D] mx-auto rounded-full"></div>
                    <p class="text-gray-400 mt-2">لا تفوت الفرصة! عروض وخصومات مميزة</p>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($activeOffers as $index => $offer)
                        <div class="relative glass-card rounded-2xl p-5 border-2 border-[#c17551]/30 card-hover overflow-hidden" data-aos="fade-up" data-aos-delay="{{ ($index % 6) * 100 }}">
                            <div class="absolute top-0 right-0"><div class="bg-gradient-to-r from-[#c17551] to-[#8E3D1D] text-black px-3 py-0.5 rounded-bl-xl font-bold text-xs">خصم {{ round((($offer->original_price - $offer->discount_price) / $offer->original_price) * 100) }}%</div></div>
                            <div class="text-center">
                                <div class="text-4xl mb-2">🎉</div>
                                <h3 class="text-xl font-bold text-[#c17551] mb-2">{{ $offer->name }}</h3>
                                <h4 class="text-md text-gray-300 mb-3">{{ $offer->name_ar }}</h4>
                                <div class="flex items-center justify-center gap-3 mb-3"><span class="text-gray-400 line-through text-lg">{{ number_format($offer->original_price, 2) }} JOD</span><span class="text-[#c17551] text-2xl font-bold">{{ number_format($offer->discount_price, 2) }} JOD</span></div>
                                @if($offer->valid_until)<div class="flex items-center justify-center gap-2 text-gray-500 text-xs"><span>⏰</span><span>ينتهي: {{ \Carbon\Carbon::parse($offer->valid_until)->format('Y/m/d') }}</span></div>@endif
                                <button class="w-full mt-4 py-2 rounded-lg bg-gradient-to-r from-[#c17551] to-[#8E3D1D] text-black font-bold text-sm hover:shadow-xl transition-all transform hover:scale-105">استفد من العرض</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- Empty State -->
        @if($totalPlaces == 0 && $approvedHotels->count() == 0 && $approvedRestaurants->count() == 0 && $approvedGuides->count() == 0 && $activeOffers->count() == 0)
        <section class="py-16 relative z-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center"><div class="glass-card rounded-3xl p-12"><div class="text-6xl mb-4">🏝️</div><h3 class="text-2xl font-bold text-white mb-2">قريباً</h3><p class="text-gray-400">سيتم إضافة المعلومات لهذه المحافظة قريباً</p></div></div>
        </section>
        @endif

        <!-- Back to All Destinations Button -->
        <section class="py-8 relative z-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
                <a href="{{ route('destinations') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white/5 border border-white/10 text-gray-300 hover:text-[#c17551] hover:border-[#c17551] transition-all cursor-pointer no-underline">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>جميع المحافظات</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-[#050302] border-t border-white/10 pt-16 pb-8 relative overflow-hidden z-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="md:col-span-2"><div class="flex items-center gap-3 mb-4"><span class="font-serif text-3xl font-black text-[#c17551]">Wayn?</span></div><p class="text-gray-500 text-sm leading-relaxed max-w-md" x-text="language === 'ar' ? 'منصة السياحة الأردنية الأولى التي تجمع بين التكنولوجيا المتقدمة والأصالة الأردنية، لتقديم تجربة سياحية لا مثيل لها.' : 'The ultimate Jordanian tourism platform combining advanced tech with authentic hospitality.'"></p></div>
                <div><h4 class="text-white font-bold mb-4 uppercase tracking-wider" x-text="language === 'ar' ? 'المنصة' : 'Platform'"></h4><ul class="space-y-3"><li><a href="{{ route('login') }}" class="text-gray-400 hover:text-[#c17551] transition-colors text-sm no-underline" x-text="language === 'ar' ? 'تسجيل الدخول' : 'Sign In'"></a></li><li><a href="{{ route('register') }}" class="text-gray-400 hover:text-[#c17551] transition-colors text-sm no-underline" x-text="language === 'ar' ? 'انضم إلينا كشريك' : 'Join as Partner'"></a></li></ul></div>
            </div>
            <div class="border-t border-white/5 pt-8 flex flex-col md:flex-row justify-between items-center gap-4"><p class="text-gray-600 text-sm font-medium">&copy; 2026 Wayn Platform. All rights reserved.</p><div class="flex items-center gap-2 text-gray-600 text-sm font-medium">Built with <svg class="w-4 h-4 text-[#CE1126] fill-current animate-pulse" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg> in Jordan 🇯🇴</div></div>
        </div>
    </footer>

    <script>
        function destinationPage() {
            return {
                language: localStorage.getItem('wayn_lang') || 'ar',
                scrolled: false,
                activeTab: 'attractions',
                mouseX: 0, mouseY: 0,
                init() {
                    document.documentElement.dir = this.language === 'ar' ? 'rtl' : 'ltr';
                    AOS.init({ once: false, offset: 100, duration: 600 });
                    window.addEventListener('scroll', () => { this.scrolled = window.scrollY > 20; this.updateActiveTab(); });
                    this.$watch('language', val => { localStorage.setItem('wayn_lang', val); document.documentElement.dir = val === 'ar' ? 'rtl' : 'ltr'; location.reload(); });
                },
                toggleLang() { this.language = this.language === 'ar' ? 'en' : 'ar'; },
                updateGlow(e) { this.mouseX = e.clientX; this.mouseY = e.clientY + window.scrollY; },
                updateActiveTab() { const sections = ['attractions', 'hotels', 'restaurants', 'guides', 'offers']; for (let section of sections) { const el = document.getElementById(`section-${section}`); if (el) { const rect = el.getBoundingClientRect(); if (rect.top <= 150 && rect.bottom >= 150) { this.activeTab = section; break; } } } }
            }
        }
        function scrollToSection(sectionId) { const element = document.getElementById(`section-${sectionId}`); if (element) { const offset = 100; const elementPosition = element.getBoundingClientRect().top; const offsetPosition = elementPosition + window.pageYOffset - offset; window.scrollTo({ top: offsetPosition, behavior: 'smooth' }); } }
    </script>
</body>
</html>