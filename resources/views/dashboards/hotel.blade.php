@php
    use App\Models\HotelProfile;
    use App\Models\City;
    
    $user = Auth::user();
    $hotel = HotelProfile::where('user_id', $user->id)->first();
    $cities = City::all();
@endphp

@extends('layouts.dashboard')

@section('content')
<div class="theme-hotel flex h-screen w-full bg-[#070b14] text-[#e0e6ed] font-sans overflow-hidden transition-colors duration-500"
     style="--dynamic-primary: #457B9D; --dynamic-glow: rgba(69, 123, 157, 0.4);"
     x-data="hotelDashboard()"
     :dir="language === 'ar' ? 'rtl' : 'ltr'">

    <aside class="w-72 bg-[#0c1421] border-r border-[#1a273b] flex-shrink-0 hidden md:flex flex-col z-[60] transition-all duration-300 shadow-[4px_0_30px_rgba(0,0,0,0.8)]"
           :class="{'block absolute inset-y-0 left-0': sidebarOpen, 'hidden': !sidebarOpen}">

        <div class="p-6 border-b border-[#1a273b] flex justify-between items-center bg-gradient-to-b from-[#457B9D]/10 to-transparent">
             <a href="/" class="flex items-center gap-3 no-underline group">
                <div class="p-2 bg-gradient-to-br from-[#457B9D] to-[#1D3557] rounded-xl shadow-[0_0_20px_var(--dynamic-glow)] transform group-hover:rotate-12 transition-transform duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div>
                    <span class="block text-2xl font-black font-serif text-white tracking-wider">Wayn Hotel</span>
                    <span class="block text-xs text-[#A8DADC] font-bold uppercase tracking-widest">Resort Master</span>
                </div>
             </a>
             <button @click="sidebarOpen = false" class="md:hidden text-gray-400 hover:text-[#457B9D] bg-transparent border-none cursor-pointer">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
             </button>
        </div>

        <nav class="flex-1 p-5 space-y-3 overflow-y-auto">
            <button @click="activeTab = 'overview'"
                    class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer ltr:text-left rtl:text-right group"
                    :class="activeTab === 'overview' ? 'bg-[#457B9D]/10 border-[#457B9D]/30 text-[#A8DADC] shadow-[0_0_15px_var(--dynamic-glow)]' : 'text-gray-400 hover:bg-[#121d2e] hover:text-white'">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6z"></path></svg>
                <span x-text="language === 'ar' ? 'الاستقبال' : 'Front Desk'"></span>
            </button>

            <button @click="activeTab = 'business'"
                    class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer ltr:text-left rtl:text-right group"
                    :class="activeTab === 'business' ? 'bg-[#457B9D]/10 border-[#457B9D]/30 text-[#A8DADC] shadow-[0_0_15px_var(--dynamic-glow)]' : 'text-gray-400 hover:bg-[#121d2e] hover:text-white'">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                <span x-text="language === 'ar' ? 'معلومات الفندق' : 'Hotel Info'"></span>
                @if(!$hotel)
                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full ml-auto">!</span>
                @elseif($hotel->status === 'pending')
                    <span class="bg-yellow-500 text-black text-xs px-2 py-1 rounded-full ml-auto">Pending</span>
                @elseif($hotel->status === 'approved')
                    <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full ml-auto">Active</span>
                @endif
            </button>
        </nav>

        <div class="p-6 border-t border-[#1a273b] space-y-3">
            <a href="/" class="flex items-center justify-center gap-3 px-4 py-3 rounded-xl border border-[#1a273b] text-gray-400 hover:text-white hover:border-[#457B9D] transition-all no-underline font-bold">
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
        <header class="h-24 bg-[#0c1421]/90 backdrop-blur-xl border-b border-[#1a273b] flex items-center justify-between px-6 lg:px-10 z-50 sticky top-0 shadow-lg">
             <div class="flex items-center gap-4">
                 <button @click="sidebarOpen = true" class="md:hidden p-2 text-gray-400 hover:text-[#457B9D] rounded-lg cursor-pointer bg-transparent border-none">
                     <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                 </button>
                 <h2 class="text-3xl font-black text-white hidden sm:block">
                     <span x-text="language === 'ar' ? 'أهلاً بك، ' : 'Welcome, '"></span>
                     <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#457B9D] to-[#A8DADC]">{{ $user->name }}</span> 🛎️
                 </h2>
             </div>
             <div class="flex items-center gap-6">
                @if($hotel)
                <div class="hidden md:flex items-center gap-2 text-sm">
                    <span class="w-2 h-2 rounded-full 
                        {{ $hotel->status === 'approved' ? 'bg-emerald-500' : ($hotel->status === 'pending' ? 'bg-yellow-500' : 'bg-red-500') }}">
                    </span>
                    <span class="text-gray-400">
                        {{ $hotel->status === 'approved' ? 'Verified' : ($hotel->status === 'pending' ? 'Pending Approval' : 'Rejected') }}
                    </span>
                </div>
                @endif
                <button @click="toggleLang()" class="w-12 h-12 rounded-2xl border border-[#1a273b] bg-[#121d2e] hover:border-[#457B9D] text-sm font-bold text-[#A8DADC] cursor-pointer transition-all shadow-inner">
                    <span x-show="language === 'en'" class="font-arabic text-lg">ع</span>
                    <span x-show="language === 'ar'" class="text-xs">EN</span>
                </button>
             </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 md:p-10 relative bg-transparent z-10">
            
            <!-- Overview Tab (يظهر فقط بعد الموافقة) -->
            @if($hotel && $hotel->status === 'approved')
            <div x-show="activeTab === 'overview'" x-transition x-cloak>
                <div class="bg-[#0c1421] border border-[#1a273b] rounded-[2.5rem] overflow-hidden shadow-2xl relative">
                    <div class="h-96 relative bg-[#121d2e]">
                        <img src="{{ $hotel->image_url ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1200&h=500&fit=crop' }}" 
                            class="w-full h-full object-cover"
                             alt="{{ $hotel->hotel_name }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0c1421] via-transparent to-transparent"></div>
                        <div class="absolute bottom-10 left-10">
                            <h3 class="text-4xl font-black text-white mb-2">{{ $hotel->hotel_name }}</h3>
                            <p class="text-gray-300">{{ Str::limit($hotel->description ?? 'Property overview', 150) }}</p>
                            <p class="text-[#A8DADC] text-sm mt-2">{{ $hotel->address ?? 'Address not specified' }}</p>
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
                            <span x-text="language === 'ar' ? 'معلومات الفندق' : 'Hotel Information'"></span>
                        </h2>
                        <p class="text-gray-400 text-lg">
                            <span x-text="language === 'ar' ? 'أضف معلومات فندقك ليتم اعتمادها من قبل الإدارة' : 'Add your hotel information to get approved by admin'"></span>
                        </p>
                    </div>

                    @if(!$hotel)
                        <form method="POST" action="{{ route('hotel.register.store') }}" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            
                            <div class="bg-[#0c1421] border border-[#1a273b] rounded-2xl p-6">
                                <label class="block text-[#A8DADC] font-bold mb-3">نوع النشاط / Business Type</label>
                                <div class="bg-[#070b14] rounded-xl px-4 py-3 text-white">
                                    🏨 فندق / Hotel
                                </div>
                            </div>

                            <div class="bg-[#0c1421] border border-[#1a273b] rounded-2xl p-6">
                                <label class="block text-[#A8DADC] font-bold mb-2">اسم الفندق / Hotel Name *</label>
                                <input type="text" name="hotel_name" value="{{ old('hotel_name') }}" required
                                       class="w-full bg-[#070b14] border border-[#1a273b] rounded-xl px-4 py-3 text-white focus:border-[#457B9D] focus:outline-none transition"
                                       placeholder="مثال: Grand Hyatt Amman / Amman Rotana">
                                @error('hotel_name')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="bg-[#0c1421] border border-[#1a273b] rounded-2xl p-6">
                                <label class="block text-[#A8DADC] font-bold mb-2">المدينة / City *</label>
                                <select name="city_id" required class="w-full bg-[#070b14] border border-[#1a273b] rounded-xl px-4 py-3 text-white focus:border-[#457B9D] focus:outline-none transition">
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

                            <div class="bg-[#0c1421] border border-[#1a273b] rounded-2xl p-6">
                                <label class="block text-[#A8DADC] font-bold mb-2">الوصف / Description</label>
                                <textarea name="description" rows="4" 
                                          class="w-full bg-[#070b14] border border-[#1a273b] rounded-xl px-4 py-3 text-white focus:border-[#457B9D] focus:outline-none transition"
                                          placeholder="وصف مختصر عن الفندق والخدمات المقدمة...">{{ old('description') }}</textarea>
                            </div>

                            <div class="bg-[#0c1421] border border-[#1a273b] rounded-2xl p-6">
                                <label class="block text-[#A8DADC] font-bold mb-2">العنوان / Address</label>
                                <input type="text" name="address" value="{{ old('address') }}"
                                       class="w-full bg-[#070b14] border border-[#1a273b] rounded-xl px-4 py-3 text-white focus:border-[#457B9D] focus:outline-none transition"
                                       placeholder="المدينة، المنطقة، الشارع">
                            </div>

                            <div class="bg-[#0c1421] border border-[#1a273b] rounded-2xl p-6">
                                <label class="block text-[#A8DADC] font-bold mb-2">رقم الهاتف / Phone</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}"
                                       class="w-full bg-[#070b14] border border-[#1a273b] rounded-xl px-4 py-3 text-white focus:border-[#457B9D] focus:outline-none transition"
                                       placeholder="+962 X XXX XXXX">
                            </div>

                            <div class="bg-[#0c1421] border border-[#1a273b] rounded-2xl p-6">
                                <label class="block text-[#A8DADC] font-bold mb-2">عدد النجوم / Stars</label>
                                <select name="stars" class="w-full bg-[#070b14] border border-[#1a273b] rounded-xl px-4 py-3 text-white focus:border-[#457B9D] focus:outline-none transition">
                                    <option value="1">⭐ 1 نجمة</option>
                                    <option value="2">⭐⭐ 2 نجمتين</option>
                                    <option value="3">⭐⭐⭐ 3 نجوم</option>
                                    <option value="4">⭐⭐⭐⭐ 4 نجوم</option>
                                    <option value="5">⭐⭐⭐⭐⭐ 5 نجوم</option>
                                </select>
                            </div>

                            <div class="bg-[#0c1421] border border-[#1a273b] rounded-2xl p-6">
                                <label class="block text-[#A8DADC] font-bold mb-2">صورة الفندق / Hotel Image</label>
                                <input type="file" name="image" accept="image/*"
                                       class="w-full bg-[#070b14] border border-[#1a273b] rounded-xl px-4 py-3 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#457B9D] file:text-white hover:file:bg-[#1D3557]">
                                <p class="text-gray-500 text-xs mt-2">PNG, JPG, GIF (Max 2MB)</p>
                            </div>

                            <div class="flex justify-center pt-6">
                                <button type="submit" class="px-10 py-4 bg-gradient-to-r from-[#457B9D] to-[#1D3557] text-white rounded-xl font-black text-lg hover:shadow-xl hover:shadow-[#457B9D]/30 transition-all transform hover:scale-105">
                                    <span x-text="language === 'ar' ? 'إرسال الطلب للموافقة' : 'Submit for Approval'"></span> ✦
                                </button>
                            </div>
                        </form>

                    @elseif($hotel->status === 'pending')
                        <div class="bg-yellow-500/10 border border-yellow-500/30 rounded-2xl p-8 text-center">
                            <div class="text-6xl mb-4">⏳</div>
                            <h3 class="text-2xl font-bold text-yellow-500 mb-3">طلبك قيد المراجعة</h3>
                            <p class="text-gray-400 text-lg">تم إرسال معلومات فندقك إلى الإدارة للمراجعة.</p>
                            <p class="text-gray-500 mt-2">سيتم إشعارك عند الموافقة على طلبك.</p>
                            <div class="mt-6 p-4 bg-[#070b14] rounded-xl text-right">
                                <p class="text-gray-300"><span class="text-[#A8DADC]">اسم الفندق:</span> {{ $hotel->hotel_name }}</p>
                                <p class="text-gray-300 mt-1"><span class="text-[#A8DADC]">تاريخ الإرسال:</span> {{ $hotel->created_at->format('Y/m/d') }}</p>
                            </div>
                        </div>

                    @elseif($hotel->status === 'approved')
                        <div class="bg-emerald-500/10 border border-emerald-500/30 rounded-2xl p-8 text-center">
                            <div class="text-6xl mb-4">✅</div>
                            <h3 class="text-2xl font-bold text-emerald-400 mb-3">تم اعتماد فندقك</h3>
                            <p class="text-gray-400">فندقك معتمد ويظهر الآن في الموقع.</p>
                            <div class="mt-6 p-4 bg-[#070b14] rounded-xl text-right">
                                <p class="text-gray-300"><span class="text-[#A8DADC]">اسم الفندق:</span> {{ $hotel->hotel_name }}</p>
                                <p class="text-gray-300 mt-1"><span class="text-[#A8DADC]">عدد النجوم:</span> {{ str_repeat('⭐', $hotel->stars) }}</p>
                            </div>
                        </div>

                    @elseif($hotel->status === 'rejected')
                        <div class="bg-red-500/10 border border-red-500/30 rounded-2xl p-8 text-center">
                            <div class="text-6xl mb-4">❌</div>
                            <h3 class="text-2xl font-bold text-red-400 mb-3">تم رفض الطلب</h3>
                            <p class="text-gray-400">عذراً، لم تتم الموافقة على طلبك. يرجى مراجعة البيانات وإعادة المحاولة.</p>
                            <form method="POST" action="{{ route('hotel.resubmit') }}" class="mt-6">
                                @csrf
                                <button type="submit" class="px-6 py-3 bg-[#457B9D] text-white rounded-xl font-bold hover:bg-[#1D3557] transition">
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
    function hotelDashboard() {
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

            showToast(message, colorClass = 'bg-[#0c1421] border-[#457B9D]') {
                const container = document.getElementById('toast-container');
                const toast = document.createElement('div');
                toast.className = `${colorClass} text-white px-8 py-5 rounded-[2rem] shadow-2xl font-black flex items-center gap-4 transform translate-y-10 opacity-0 transition-all duration-500 border pointer-events-auto`;
                toast.innerHTML = `<span class='text-2xl font-serif text-[#A8DADC]'>✦</span> <span class='text-lg'>${message}</span>`;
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