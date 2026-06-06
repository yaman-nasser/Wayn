<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr" x-data="destinationsPage()">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>محافظات الأردن | {{ config('app.name', 'Wayn?') }} | Authentic Jordan</title>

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
            background-image:
                linear-gradient(to right, rgba(193,117,81,0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(193,117,81,0.03) 1px, transparent 1px);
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

        /* Card hover effect */
        .city-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .city-card:hover {
            transform: translateY(-8px);
            border-color: #c17551 !important;
        }
        
        .city-card:hover .city-image {
            transform: scale(1.1);
        }
        
        .city-image {
            transition: transform 0.6s ease;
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
                <div>
                    <div class="font-serif text-2xl font-black text-gradient-brown tracking-tight">Wayn?</div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ url('/#modes') }}" class="text-sm font-bold text-gray-300 hover:text-[#c17551] transition-colors no-underline">التجارب</a>
                <a href="{{ url('/#planner') }}" class="text-sm font-bold text-gray-300 hover:text-[#c17551] transition-colors no-underline">مخطط الذكاء الاصطناعي</a>
                <a href="{{ url('/#currency') }}" class="text-sm font-bold text-gray-300 hover:text-[#c17551] transition-colors no-underline">العملات</a>

                <!-- Cities Dropdown -->
                <div class="cities-dropdown">
                    <button class="text-sm font-bold text-gray-300 hover:text-[#c17551] transition-colors border-none bg-transparent cursor-pointer inline-flex items-center gap-1">
                        <span x-text="language === 'ar' ? 'المحافظات' : 'Cities'"></span>
                        <svg class="w-4 h-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                    
                    <div class="cities-dropdown-menu">
                        @if(isset($cities) && $cities->count() > 0)
                            @foreach($cities as $cityItem)
                                <a href="{{ route('destinations.show', $cityItem->id) }}" class="dropdown-item">
                                    <div class="flex items-center gap-3">
                                        <span>📍</span>
                                        <span>{{ $cityItem->name }}</span>
                                    </div>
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
        <section class="relative py-16 text-center">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 mt-8" style="margin-top: 10%;">
              
                <h1 class="text-4xl md:text-6xl lg:text-7xl font-black font-serif text-white mb-4" data-aos="fade-up">
                    <span class="text-gradient-brown">محافظات</span> الأردن
                </h1>
                
                <div class="w-24 h-1 bg-gradient-to-r from-[#c17551] to-[#8E3D1D] mx-auto rounded-full mb-6" data-aos="fade-up" data-aos-delay="100"></div>
                
                <p class="text-lg text-gray-400 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
                    اكتشف جمال الأردن من خلال محافظاته المتنوعة، كل محافظة تقدم تجربة فريدة من نوعها
                </p>
            </div>
        </section>

        <!-- Cities Grid -->
        <section class="py-12 relative z-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($cities as $index => $city)
                        @php
                            $defaultImage = 'https://images.unsplash.com/photo-1605420025880-48e5bcfa3fcc?w=800&h=500&fit=crop';
                            $cityImage = $city->image_url ?? $defaultImage;
                        @endphp
                        <a href="{{ route('destinations.show', $city->id) }}" 
                           class="glass-card rounded-2xl overflow-hidden border border-white/10 city-card no-underline block"
                           data-aos="fade-up" data-aos-delay="{{ ($index % 8) * 50 }}">
                            
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ $cityImage }}" 
                                     alt="{{ $city->name }}"
                                     onerror="this.src='{{ $defaultImage }}'"
                                     class="city-image w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                                
                                <!-- City Name Overlay -->
                                <div class="absolute bottom-0 left-0 right-0 p-4">
                                    <h3 class="text-2xl font-bold text-white">{{ $city->name }}</h3>
                                    <p class="text-[#c17551] text-sm">{{ $city->name_ar }}</p>
                                </div>
                            </div>
                            
                            <div class="p-5">
                                <p class="text-gray-400 text-sm leading-relaxed line-clamp-3">
                                    {{ Str::limit($city->description ?? 'اكتشف المعالم السياحية والفنادق والمطاعم في هذه المحافظة الجميلة', 100) }}
                                </p>
                                
                                <div class="mt-4 flex items-center justify-between">
                                    <div class="flex items-center gap-3 text-xs text-gray-500">
                                        <span class="flex items-center gap-1">🗿 {{ $city->attractions->count() }}</span>
                                        <span class="flex items-center gap-1">🏨 {{ $city->hotels->count() }}</span>
                                        <span class="flex items-center gap-1">🍽️ {{ $city->restaurants->count() }}</span>
                                    </div>
                                    <span class="text-[#c17551] text-sm font-bold group-hover:translate-x-1 transition-transform inline-flex items-center gap-1">
                                        استكشف <span>→</span>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Statistics Summary -->
        <section class="py-16 relative z-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="glass-card rounded-3xl p-8 text-center">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div data-aos="fade-up">
                            <div class="text-4xl font-black text-[#c17551]">{{ $cities->count() }}</div>
                            <p class="text-gray-400 text-sm mt-1">مدينة ومحافظة</p>
                        </div>
                        <div data-aos="fade-up" data-aos-delay="100">
                            @php $totalAttractions = $cities->sum(fn($c) => $c->attractions->count()); @endphp
                            <div class="text-4xl font-black text-[#c17551]">{{ $totalAttractions }}+</div>
                            <p class="text-gray-400 text-sm mt-1">معلم سياحي</p>
                        </div>
                        <div data-aos="fade-up" data-aos-delay="200">
                            @php $totalPartners = $cities->sum(fn($c) => $c->hotels->count() + $c->restaurants->count()); @endphp
                            <div class="text-4xl font-black text-[#c17551]">{{ $totalPartners }}+</div>
                            <p class="text-gray-400 text-sm mt-1">شريك وفندق ومطعم</p>
                        </div>
                        <div data-aos="fade-up" data-aos-delay="300">
                            <div class="text-4xl font-black text-[#c17551]">24/7</div>
                            <p class="text-gray-400 text-sm mt-1">دعم سياحي</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Back to Home Button -->
        <section class="py-8 relative z-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white/5 border border-white/10 text-gray-300 hover:text-[#c17551] hover:border-[#c17551] transition-all no-underline">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span>العودة إلى الصفحة الرئيسية</span>
                </a>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-[#050302] border-t border-white/10 pt-16 pb-8 relative overflow-hidden z-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="font-serif text-3xl font-black text-[#c17551]">Wayn?</span>
                    </div>
                    <p class="text-gray-500 text-sm leading-relaxed max-w-md" x-text="language === 'ar' ? 'منصة السياحة الأردنية الأولى التي تجمع بين التكنولوجيا المتقدمة والأصالة الأردنية، لتقديم تجربة سياحية لا مثيل لها.' : 'The ultimate Jordanian tourism platform combining advanced tech with authentic hospitality.'"></p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4 uppercase tracking-wider" x-text="language === 'ar' ? 'المنصة' : 'Platform'"></h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('login') }}" class="text-gray-400 hover:text-[#c17551] transition-colors text-sm no-underline" x-text="language === 'ar' ? 'تسجيل الدخول' : 'Sign In'"></a></li>
                        <li><a href="{{ route('register') }}" class="text-gray-400 hover:text-[#c17551] transition-colors text-sm no-underline" x-text="language === 'ar' ? 'انضم إلينا كشريك' : 'Join as Partner'"></a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/5 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-600 text-sm font-medium">&copy; 2026 Wayn Platform. All rights reserved.</p>
                <div class="flex items-center gap-2 text-gray-600 text-sm font-medium">Built with <svg class="w-4 h-4 text-[#CE1126] fill-current animate-pulse" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg> in Jordan 🇯🇴</div>
            </div>
        </div>
    </footer>

    <style>
        /* Dropdown styles */
        .cities-dropdown {
            position: relative;
        }
        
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

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    <script>
        function destinationsPage() {
            return {
                language: localStorage.getItem('wayn_lang') || 'ar',
                scrolled: false,
                mouseX: 0,
                mouseY: 0,

                init() {
                    document.documentElement.dir = this.language === 'ar' ? 'rtl' : 'ltr';
                    AOS.init({ once: true, offset: 100, duration: 600 });

                    window.addEventListener('scroll', () => {
                        this.scrolled = window.scrollY > 20;
                    });

                    this.$watch('language', val => {
                        localStorage.setItem('wayn_lang', val);
                        document.documentElement.dir = val === 'ar' ? 'rtl' : 'ltr';
                        location.reload();
                    });
                },

                toggleLang() { 
                    this.language = this.language === 'ar' ? 'en' : 'ar'; 
                },
                
                updateGlow(e) { 
                    this.mouseX = e.clientX; 
                    this.mouseY = e.clientY + window.scrollY; 
                }
            }
        }
    </script>
</body>
</html>