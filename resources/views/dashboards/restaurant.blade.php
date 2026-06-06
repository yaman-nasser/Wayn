@php
    use App\Models\RestaurantProfile;
    use App\Models\City;
    
    $user = Auth::user();
    $restaurant = RestaurantProfile::where('user_id', $user->id)->first();
    $cities = City::all();
@endphp

@extends('layouts.dashboard')

@section('content')
<div class="theme-restaurant flex h-screen w-full bg-[#120a07] text-[#f5ebd9] font-sans overflow-hidden transition-colors duration-500"
     style="--dynamic-primary: #F4A261; --dynamic-glow: rgba(244, 162, 97, 0.4);"
     x-data="restaurantDashboard()"
     :dir="language === 'ar' ? 'rtl' : 'ltr'">

    <aside class="w-72 bg-[#1a0f0a] border-r border-[#2e1c12] flex-shrink-0 hidden md:flex flex-col z-[60] transition-all duration-300 shadow-[4px_0_30px_rgba(0,0,0,0.8)]"
           :class="{'block absolute inset-y-0 left-0': sidebarOpen, 'hidden': !sidebarOpen}">

        <div class="p-6 border-b border-[#2e1c12] flex justify-between items-center bg-gradient-to-b from-[#F4A261]/10 to-transparent">
             <a href="/" class="flex items-center gap-3 no-underline group">
                <div class="p-2 bg-gradient-to-br from-[#F4A261] to-[#E76F51] rounded-xl shadow-[0_0_20px_var(--dynamic-glow)] transform group-hover:rotate-12 transition-transform duration-300">
                    <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                </div>
                <div>
                    <span class="block text-2xl font-black font-serif text-transparent bg-clip-text bg-gradient-to-r from-[#F4A261] to-[#E76F51] tracking-wider">Wayn Food</span>
                    <span class="block text-xs text-[#F4A261] font-bold uppercase tracking-widest">Kitchen Partner</span>
                </div>
             </a>
             <button @click="sidebarOpen = false" class="md:hidden text-gray-400 hover:text-[#F4A261] bg-transparent border-none cursor-pointer">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
             </button>
        </div>

        <nav class="flex-1 p-5 space-y-3 overflow-y-auto">
            <button @click="activeTab = 'overview'"
                    class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer ltr:text-left rtl:text-right group"
                    :class="activeTab === 'overview' ? 'bg-[#F4A261]/10 border-[#F4A261]/30 text-[#F4A261] shadow-[0_0_15px_var(--dynamic-glow)]' : 'text-gray-400 hover:bg-[#2e1c12]/50 hover:text-white'">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                <span x-text="language === 'ar' ? 'نظرة عامة' : 'Analytics'"></span>
            </button>

            <button @click="activeTab = 'business'"
                    class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer ltr:text-left rtl:text-right group"
                    :class="activeTab === 'business' ? 'bg-[#F4A261]/10 border-[#F4A261]/30 text-[#F4A261] shadow-[0_0_15px_var(--dynamic-glow)]' : 'text-gray-400 hover:bg-[#2e1c12]/50 hover:text-white'">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                <span x-text="language === 'ar' ? 'معلومات المطعم' : 'Restaurant Info'"></span>
                @if(!$restaurant)
                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full ml-auto">!</span>
                @elseif($restaurant->status === 'pending')
                    <span class="bg-yellow-500 text-black text-xs px-2 py-1 rounded-full ml-auto">Pending</span>
                @elseif($restaurant->status === 'approved')
                    <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full ml-auto">Active</span>
                @endif
            </button>
        </nav>

        <div class="p-6 border-t border-[#2e1c12] space-y-3">
            <a href="/" class="flex items-center justify-center gap-3 px-4 py-3 rounded-xl border border-[#2e1c12] text-gray-400 hover:text-white hover:border-[#F4A261] transition-all no-underline font-bold">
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
        <header class="h-24 bg-[#120a07]/90 backdrop-blur-xl border-b border-[#2e1c12] flex items-center justify-between px-6 lg:px-10 z-50 sticky top-0 shadow-lg">
             <div class="flex items-center gap-4">
                 <button @click="sidebarOpen = true" class="md:hidden p-2 text-gray-400 hover:text-[#F4A261] rounded-lg cursor-pointer bg-transparent border-none">
                     <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                 </button>
                 <h2 class="text-3xl font-black text-white hidden sm:block">
                     <span x-text="language === 'ar' ? 'يا هلا بالشيف، ' : 'Welcome, Chef '"></span>
                     <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#F4A261] to-[#E76F51]">{{ $user->name }}</span> 👨‍🍳
                 </h2>
             </div>
             <div class="flex items-center gap-6">
                @if($restaurant)
                <div class="hidden md:flex items-center gap-2 text-sm">
                    <span class="w-2 h-2 rounded-full 
                        {{ $restaurant->status === 'approved' ? 'bg-emerald-500' : ($restaurant->status === 'pending' ? 'bg-yellow-500' : 'bg-red-500') }}">
                    </span>
                    <span class="text-gray-400">
                        {{ $restaurant->status === 'approved' ? 'Verified' : ($restaurant->status === 'pending' ? 'Pending Approval' : 'Rejected') }}
                    </span>
                </div>
                @endif
                <button @click="toggleLang()" class="w-12 h-12 rounded-2xl border border-[#2e1c12] bg-[#1a0f0a] hover:border-[#F4A261] text-sm font-bold text-gray-300 cursor-pointer transition-all shadow-inner">
                    <span x-show="language === 'en'" class="font-arabic text-lg">ع</span>
                    <span x-show="language === 'ar'" class="text-xs">EN</span>
                </button>
             </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 md:p-10 relative bg-transparent z-10">
            
            <!-- Overview Tab (يظهر فقط بعد الموافقة) -->
            @if($restaurant && $restaurant->status === 'approved')
            <div x-show="activeTab === 'overview'" x-transition x-cloak>
                <div class="bg-[#1a0f0a] border border-[#2e1c12] rounded-[2.5rem] overflow-hidden shadow-2xl relative">
                    <div class="h-96 relative bg-[#2e1c12]">
                        <img src="{{ $restaurant->image_url ?? 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1200&h=500&fit=crop' }}" 
                             class="w-full h-full object-cover"
                             alt="{{ $restaurant->restaurant_name }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1a0f0a] via-transparent to-transparent"></div>
                        <div class="absolute bottom-10 left-10">
                            <h3 class="text-4xl font-black text-white mb-2">{{ $restaurant->restaurant_name }}</h3>
                            <p class="text-gray-300">{{ Str::limit($restaurant->description ?? 'Restaurant overview', 150) }}</p>
                            <p class="text-[#F4A261] text-sm mt-2">{{ $restaurant->city->name ?? 'City not specified' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Business Registration Tab -->
            <div x-show="activeTab === 'business'" x-transition x-cloak>
                <div class="max-w-4xl mx-auto">
                    
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-emerald-500/20 border border-emerald-500/50 rounded-xl text-emerald-400">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-500/20 border border-red-500/50 rounded-xl text-red-400">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="mb-10 text-center">
                        <h2 class="text-4xl font-black text-white mb-3">
                            <span x-text="language === 'ar' ? 'معلومات المطعم' : 'Restaurant Information'"></span>
                        </h2>
                        <p class="text-gray-400 text-lg">
                            <span x-text="language === 'ar' ? 'أضف معلومات مطعمك ليتم اعتمادها من قبل الإدارة' : 'Add your restaurant information to get approved by admin'"></span>
                        </p>
                    </div>

                    @if(!$restaurant)
                        <form method="POST" action="{{ route('restaurant.register.store') }}" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            
                            <div class="bg-[#1a0f0a] border border-[#2e1c12] rounded-2xl p-6">
                                <label class="block text-[#F4A261] font-bold mb-3">نوع النشاط / Business Type</label>
                                <div class="bg-[#120a07] rounded-xl px-4 py-3 text-white">
                                    🍽️ مطعم / Restaurant
                                </div>
                            </div>

                            <div class="bg-[#1a0f0a] border border-[#2e1c12] rounded-2xl p-6">
                                <label class="block text-[#F4A261] font-bold mb-2">اسم المطعم / Restaurant Name *</label>
                                <input type="text" name="restaurant_name" value="{{ old('restaurant_name') }}" required
                                       class="w-full bg-[#120a07] border border-[#2e1c12] rounded-xl px-4 py-3 text-white focus:border-[#F4A261] focus:outline-none transition"
                                       placeholder="مثال: Zajal Restaurant / Hashem Restaurant">
                                @error('restaurant_name')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="bg-[#1a0f0a] border border-[#2e1c12] rounded-2xl p-6">
                                <label class="block text-[#F4A261] font-bold mb-2">المدينة / City *</label>
                                <select name="city_id" required class="w-full bg-[#120a07] border border-[#2e1c12] rounded-xl px-4 py-3 text-white focus:border-[#F4A261] focus:outline-none transition">
                                    <option value="">اختر المدينة</option>
                                    @foreach($cities as $city)
                                        <option value="{{ $city->id }}" {{ old('city_id') == $city->id ? 'selected' : '' }}>
                                            {{ $city->name }} - {{ $city->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('city_id')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="bg-[#1a0f0a] border border-[#2e1c12] rounded-2xl p-6">
                                <label class="block text-[#F4A261] font-bold mb-2">الوصف / Description</label>
                                <textarea name="description" rows="4" 
                                          class="w-full bg-[#120a07] border border-[#2e1c12] rounded-xl px-4 py-3 text-white focus:border-[#F4A261] focus:outline-none transition"
                                          placeholder="وصف مختصر عن المطعم والأطباق المقدمة...">{{ old('description') }}</textarea>
                            </div>

                            <div class="bg-[#1a0f0a] border border-[#2e1c12] rounded-2xl p-6">
                                <label class="block text-[#F4A261] font-bold mb-2">العنوان / Address</label>
                                <input type="text" name="address" value="{{ old('address') }}"
                                       class="w-full bg-[#120a07] border border-[#2e1c12] rounded-xl px-4 py-3 text-white focus:border-[#F4A261] focus:outline-none transition"
                                       placeholder="المدينة، المنطقة، الشارع">
                            </div>

                            <div class="bg-[#1a0f0a] border border-[#2e1c12] rounded-2xl p-6">
                                <label class="block text-[#F4A261] font-bold mb-2">رقم الهاتف / Phone</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}"
                                       class="w-full bg-[#120a07] border border-[#2e1c12] rounded-xl px-4 py-3 text-white focus:border-[#F4A261] focus:outline-none transition"
                                       placeholder="+962 X XXX XXXX">
                            </div>

                            <div class="bg-[#1a0f0a] border border-[#2e1c12] rounded-2xl p-6">
                                <label class="block text-[#F4A261] font-bold mb-2">رابط القائمة / Menu URL</label>
                                <input type="url" name="menu_url" value="{{ old('menu_url') }}"
                                       class="w-full bg-[#120a07] border border-[#2e1c12] rounded-xl px-4 py-3 text-white focus:border-[#F4A261] focus:outline-none transition"
                                       placeholder="https://example.com/menu">
                            </div>

                            <div class="bg-[#1a0f0a] border border-[#2e1c12] rounded-2xl p-6">
                                <label class="block text-[#F4A261] font-bold mb-2">صورة المطعم / Restaurant Image</label>
                                <input type="file" name="image" accept="image/*"
                                       class="w-full bg-[#120a07] border border-[#2e1c12] rounded-xl px-4 py-3 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#F4A261] file:text-black hover:file:bg-[#E76F51]">
                                <p class="text-gray-500 text-xs mt-2">PNG, JPG, GIF (Max 2MB)</p>
                            </div>

                            <div class="flex justify-center pt-6">
                                <button type="submit" class="px-10 py-4 bg-gradient-to-r from-[#F4A261] to-[#E76F51] text-black rounded-xl font-black text-lg hover:shadow-xl hover:shadow-[#F4A261]/30 transition-all transform hover:scale-105">
                                    <span x-text="language === 'ar' ? 'إرسال الطلب للموافقة' : 'Submit for Approval'"></span> ✦
                                </button>
                            </div>
                        </form>

                    @elseif($restaurant->status === 'pending')
                        <div class="bg-yellow-500/10 border border-yellow-500/30 rounded-2xl p-8 text-center">
                            <div class="text-6xl mb-4">⏳</div>
                            <h3 class="text-2xl font-bold text-yellow-500 mb-3">طلبك قيد المراجعة</h3>
                            <p class="text-gray-400 text-lg">تم إرسال معلومات مطعمك إلى الإدارة للمراجعة.</p>
                            <p class="text-gray-500 mt-2">سيتم إشعارك عند الموافقة على طلبك.</p>
                            <div class="mt-6 p-4 bg-[#120a07] rounded-xl text-right">
                                <p class="text-gray-300"><span class="text-[#F4A261]">اسم المطعم:</span> {{ $restaurant->restaurant_name }}</p>
                                <p class="text-gray-300 mt-1"><span class="text-[#F4A261]">تاريخ الإرسال:</span> {{ $restaurant->created_at->format('Y/m/d') }}</p>
                            </div>
                        </div>

                    @elseif($restaurant->status === 'approved')
                        <div class="bg-emerald-500/10 border border-emerald-500/30 rounded-2xl p-8 text-center">
                            <div class="text-6xl mb-4">✅</div>
                            <h3 class="text-2xl font-bold text-emerald-400 mb-3">تم اعتماد مطعمك</h3>
                            <p class="text-gray-400">مطعمك معتمد ويظهر الآن في الموقع.</p>
                            <div class="mt-6 p-4 bg-[#120a07] rounded-xl text-right">
                                <p class="text-gray-300"><span class="text-[#F4A261]">اسم المطعم:</span> {{ $restaurant->restaurant_name }}</p>
                                <p class="text-gray-300 mt-1"><span class="text-[#F4A261]">المدينة:</span> {{ $restaurant->city->name ?? 'غير محدد' }}</p>
                            </div>
                        </div>

                    @elseif($restaurant->status === 'rejected')
                        <div class="bg-red-500/10 border border-red-500/30 rounded-2xl p-8 text-center">
                            <div class="text-6xl mb-4">❌</div>
                            <h3 class="text-2xl font-bold text-red-400 mb-3">تم رفض الطلب</h3>
                            <p class="text-gray-400">عذراً، لم تتم الموافقة على طلبك. يرجى مراجعة البيانات وإعادة المحاولة.</p>
                            <form method="POST" action="{{ route('restaurant.resubmit') }}" class="mt-6">
                                @csrf
                                <button type="submit" class="px-6 py-3 bg-[#F4A261] text-black rounded-xl font-bold hover:bg-[#E76F51] transition">
                                    إعادة إرسال الطلب
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <div class="fixed bottom-8 ltr:right-8 rtl:left-8 z-[9999] flex flex-col gap-4 pointer-events-none" id="toast-container"></div>
</div>

<script>
    function restaurantDashboard() {
        return {
            language: localStorage.getItem('wayn_lang') || 'ar',
            activeTab: 'business',
            sidebarOpen: false,

            init() {
                this.$watch('language', val => {
                    localStorage.setItem('wayn_lang', val);
                    document.documentElement.dir = val === 'ar' ? 'rtl' : 'ltr';
                });
            },

            toggleLang() {
                this.language = this.language === 'ar' ? 'en' : 'ar';
            },

            showToast(message, colorClass = 'bg-[#1a0f0a] border-[#F4A261]') {
                const container = document.getElementById('toast-container');
                const toast = document.createElement('div');
                toast.className = `${colorClass} text-white px-8 py-5 rounded-[2rem] shadow-2xl font-black flex items-center gap-4 transform translate-y-10 opacity-0 transition-all duration-500 border pointer-events-auto`;
                toast.innerHTML = `<span class='text-2xl font-serif text-current'>✦</span> <span class='text-lg'>${message}</span>`;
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
@endsection