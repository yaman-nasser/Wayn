@php
    use App\Models\BusinessProfile;
    use App\Models\City;
    
    $user = Auth::user();
    $business = BusinessProfile::where('user_id', $user->id)->first();
    $cities = City::all();
@endphp

@extends('layouts.dashboard')

@section('content')
<div class="theme-assistant flex h-screen w-full bg-[#0a1a2a] text-[#e0f2f1] font-sans overflow-hidden transition-colors duration-500"
     style="--dynamic-primary: #26A69A; --dynamic-glow: rgba(38, 166, 154, 0.4);"
     x-data="assistantDashboard()"
     :dir="language === 'ar' ? 'rtl' : 'ltr'">

    <aside class="w-72 bg-[#0d1f2a] border-r border-[#1a3a4a] flex-shrink-0 hidden md:flex flex-col z-[60] transition-all duration-300 shadow-[4px_0_30px_rgba(0,0,0,0.8)]"
           :class="{'block absolute inset-y-0 left-0': sidebarOpen, 'hidden': !sidebarOpen}">

        <div class="p-6 border-b border-[#1a3a4a] flex justify-between items-center bg-gradient-to-b from-[#26A69A]/10 to-transparent">
             <a href="/" class="flex items-center gap-3 no-underline group">
                <div class="p-2 bg-gradient-to-br from-[#26A69A] to-[#1e7a6e] rounded-xl shadow-[0_0_20px_var(--dynamic-glow)] transform group-hover:rotate-12 transition-transform duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <span class="block text-2xl font-black font-serif text-transparent bg-clip-text bg-gradient-to-r from-[#26A69A] to-[#1e7a6e] tracking-wider">Wayn Assistant</span>
                    <span class="block text-xs text-[#26A69A] font-bold uppercase tracking-widest" x-text="language === 'ar' ? 'مساعد سياحي' : 'Travel Assistant'"></span>
                </div>
             </a>
             <button @click="sidebarOpen = false" class="md:hidden text-gray-400 hover:text-[#26A69A] bg-transparent border-none cursor-pointer">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
             </button>
        </div>

        <div class="p-5 border-b border-[#1a3a4a]">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-[#26A69A] to-[#1e7a6e] flex items-center justify-center text-2xl font-black text-white shadow-lg">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <div>
                    <h4 class="text-white font-bold">{{ $user->name }}</h4>
                    <p class="text-gray-400 text-sm">{{ $user->email }}</p>
                    <span class="inline-block mt-1 px-2 py-0.5 bg-[#26A69A]/20 text-[#26A69A] text-xs rounded-full" x-text="language === 'ar' ? 'مساعد سياحي' : 'Travel Assistant'"></span>
                </div>
            </div>
        </div>

        <nav class="flex-1 p-5 space-y-3 overflow-y-auto">
            <button @click="activeTab = 'overview'"
                    class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer ltr:text-left rtl:text-right group"
                    :class="activeTab === 'overview' ? 'bg-[#26A69A]/10 border-[#26A69A]/30 text-[#26A69A] shadow-[0_0_15px_var(--dynamic-glow)]' : 'text-gray-400 hover:bg-[#1a3a4a]/50 hover:text-white'">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6z"></path></svg>
                <span x-text="language === 'ar' ? 'الاستقبال' : 'Front Desk'"></span>
            </button>

            <button @click="activeTab = 'business'"
                    class="w-full flex items-center gap-4 p-4 rounded-xl transition-all duration-300 font-bold border border-transparent cursor-pointer ltr:text-left rtl:text-right group"
                    :class="activeTab === 'business' ? 'bg-[#26A69A]/10 border-[#26A69A]/30 text-[#26A69A] shadow-[0_0_15px_var(--dynamic-glow)]' : 'text-gray-400 hover:bg-[#1a3a4a]/50 hover:text-white'">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                <span x-text="language === 'ar' ? 'معلومات المساعد' : 'Assistant Info'"></span>
                @if(!$business)
                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full ml-auto">!</span>
                @elseif($business->status === 'pending')
                    <span class="bg-yellow-500 text-black text-xs px-2 py-1 rounded-full ml-auto">Pending</span>
                @elseif($business->status === 'approved')
                    <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full ml-auto">Active</span>
                @endif
            </button>
        </nav>

        <div class="p-6 border-t border-[#1a3a4a] space-y-3">
            <a href="/" class="flex items-center justify-center gap-3 px-4 py-3 rounded-xl border border-[#1a3a4a] text-gray-400 hover:text-white hover:border-[#26A69A] transition-all no-underline font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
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
        <header class="h-24 bg-[#0a1a2a]/90 backdrop-blur-xl border-b border-[#1a3a4a] flex items-center justify-between px-6 lg:px-10 z-50 sticky top-0 shadow-lg">
             <div class="flex items-center gap-4">
                 <button @click="sidebarOpen = true" class="md:hidden p-2 text-gray-400 hover:text-[#26A69A] rounded-lg cursor-pointer bg-transparent border-none">
                     <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                 </button>
                 <h2 class="text-3xl font-black text-white hidden sm:block">
                     <span x-text="language === 'ar' ? 'أهلاً بك، ' : 'Welcome, '"></span>
                     <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#26A69A] to-[#1e7a6e]">{{ $user->name }}</span> 🧭
                 </h2>
             </div>
             <div class="flex items-center gap-6">
                @if($business)
                <div class="hidden md:flex items-center gap-2 text-sm">
                    <span class="w-2 h-2 rounded-full 
                        {{ $business->status === 'approved' ? 'bg-emerald-500' : ($business->status === 'pending' ? 'bg-yellow-500' : 'bg-red-500') }}">
                    </span>
                    <span class="text-gray-400">
                        {{ $business->status === 'approved' ? 'Verified' : ($business->status === 'pending' ? 'Pending Approval' : 'Rejected') }}
                    </span>
                </div>
                @endif
                <button @click="toggleLang()" class="w-12 h-12 rounded-2xl border border-[#1a3a4a] bg-[#0d1f2a] hover:border-[#26A69A] text-sm font-bold text-gray-300 cursor-pointer transition-all shadow-inner">
                    <span x-show="language === 'en'" class="font-arabic text-lg">ع</span>
                    <span x-show="language === 'ar'" class="text-xs">EN</span>
                </button>
             </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 md:p-10 relative bg-transparent z-10">
            
            <!-- Overview Tab (يظهر فقط بعد الموافقة) -->
            @if($business && $business->status === 'approved')
            <div x-show="activeTab === 'overview'" x-transition x-cloak>
                <div class="bg-[#0d1f2a] border border-[#1a3a4a] rounded-[2.5rem] overflow-hidden shadow-2xl relative">
                    <div class="h-96 relative bg-[#1a3a4a]">
                        <img src="{{ $business->image_url ?? 'https://images.unsplash.com/photo-1581579438747-104c53d7f2c9?w=1200&h=500&fit=crop' }}" 
                             class="w-full h-full object-cover" 
                             alt="{{ $business->name }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0a1a2a] via-transparent to-transparent"></div>
                        <div class="absolute bottom-10 left-10">
                            <h3 class="text-4xl font-black text-white mb-2">{{ $business->name }}</h3>
                            <p class="text-gray-300">{{ Str::limit($business->description ?? 'مساعد سياحي محترف', 150) }}</p>
                            <p class="text-[#26A69A] text-sm mt-2">{{ $business->address ?? 'Address not specified' }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
                    <div class="bg-[#0d1f2a] border border-[#1a3a4a] p-8 rounded-[2rem] group hover:border-[#26A69A]/50 transition-all">
                        <p class="text-gray-500 font-black uppercase text-xs tracking-widest mb-2" x-text="language === 'ar' ? 'المسافرين' : 'Travelers Helped'"></p>
                        <h3 class="text-5xl font-black text-white group-hover:text-[#26A69A] transition-colors">128</h3>
                    </div>
                    <div class="bg-[#0d1f2a] border border-[#1a3a4a] p-8 rounded-[2rem] group hover:border-[#26A69A]/50 transition-all">
                        <p class="text-gray-500 font-black uppercase text-xs tracking-widest mb-2" x-text="language === 'ar' ? 'التقييم' : 'Rating'"></p>
                        <h3 class="text-5xl font-black text-white group-hover:text-[#26A69A] transition-colors">4.9 ★</h3>
                    </div>
                    <div class="bg-gradient-to-br from-[#26A69A] to-[#1e7a6e] p-8 rounded-[2rem] text-white shadow-lg">
                        <p class="font-black uppercase text-xs tracking-widest mb-2" x-text="language === 'ar' ? 'الحالة' : 'Status'"></p>
                        <h3 class="text-4xl font-black">ACTIVE</h3>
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
                            <span x-text="language === 'ar' ? 'معلومات المساعد السياحي' : 'Travel Assistant Information'"></span>
                        </h2>
                        <p class="text-gray-400 text-lg">
                            <span x-text="language === 'ar' ? 'أضف معلوماتك كمساعد سياحي ليتم اعتمادها من قبل الإدارة' : 'Add your travel assistant information to get approved by admin'"></span>
                        </p>
                    </div>

                    @if(!$business)
                        <form method="POST" action="{{ route('business.register.store') }}" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            
                            <div class="bg-[#0d1f2a] border border-[#1a3a4a] rounded-2xl p-6">
                                <label class="block text-[#26A69A] font-bold mb-3">نوع النشاط / Business Type</label>
                                <div class="bg-[#0a1a2a] rounded-xl px-4 py-3 text-white">
                                    🧭 مساعد سياحي / Travel Assistant
                                </div>
                            </div>

                            <div class="bg-[#0d1f2a] border border-[#1a3a4a] rounded-2xl p-6">
                                <label class="block text-[#26A69A] font-bold mb-2">الاسم / Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                       class="w-full bg-[#0a1a2a] border border-[#1a3a4a] rounded-xl px-4 py-3 text-white focus:border-[#26A69A] focus:outline-none transition"
                                       placeholder="مثال: أحمد محمد - Ahmed Mohammad">
                                @error('name')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="bg-[#0d1f2a] border border-[#1a3a4a] rounded-2xl p-6">
                                <label class="block text-[#26A69A] font-bold mb-2">المدينة / City *</label>
                                <select name="city_id" required class="w-full bg-[#0a1a2a] border border-[#1a3a4a] rounded-xl px-4 py-3 text-white focus:border-[#26A69A] focus:outline-none transition">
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

                            <div class="bg-[#0d1f2a] border border-[#1a3a4a] rounded-2xl p-6">
                                <label class="block text-[#26A69A] font-bold mb-2">الوصف / Description</label>
                                <textarea name="description" rows="4" 
                                          class="w-full bg-[#0a1a2a] border border-[#1a3a4a] rounded-xl px-4 py-3 text-white focus:border-[#26A69A] focus:outline-none transition"
                                          placeholder="الخدمات التي تقدمها، خبراتك، كيف يمكنك مساعدة المسافرين...">{{ old('description') }}</textarea>
                            </div>

                            <div class="bg-[#0d1f2a] border border-[#1a3a4a] rounded-2xl p-6">
                                <label class="block text-[#26A69A] font-bold mb-2">اللغات / Languages</label>
                                <input type="text" name="languages" value="{{ old('languages') }}"
                                       class="w-full bg-[#0a1a2a] border border-[#1a3a4a] rounded-xl px-4 py-3 text-white focus:border-[#26A69A] focus:outline-none transition"
                                       placeholder="مثال: العربية، الإنجليزية، الفرنسية">
                                <p class="text-gray-500 text-xs mt-1">افصل بين اللغات بفاصلة</p>
                            </div>

                            <div class="bg-[#0d1f2a] border border-[#1a3a4a] rounded-2xl p-6">
                                <label class="block text-[#26A69A] font-bold mb-2">السعر اليومي / Price Per Day (JOD)</label>
                                <input type="number" step="0.01" name="price_per_day" value="{{ old('price_per_day') }}"
                                       class="w-full bg-[#0a1a2a] border border-[#1a3a4a] rounded-xl px-4 py-3 text-white focus:border-[#26A69A] focus:outline-none transition"
                                       placeholder="مثال: 50">
                            </div>

                            <div class="bg-[#0d1f2a] border border-[#1a3a4a] rounded-2xl p-6">
                                <label class="block text-[#26A69A] font-bold mb-2">العنوان / Address</label>
                                <input type="text" name="address" value="{{ old('address') }}"
                                       class="w-full bg-[#0a1a2a] border border-[#1a3a4a] rounded-xl px-4 py-3 text-white focus:border-[#26A69A] focus:outline-none transition"
                                       placeholder="المدينة، المنطقة، الشارع">
                            </div>

                            <div class="bg-[#0d1f2a] border border-[#1a3a4a] rounded-2xl p-6">
                                <label class="block text-[#26A69A] font-bold mb-2">رقم الهاتف / Phone</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}"
                                       class="w-full bg-[#0a1a2a] border border-[#1a3a4a] rounded-xl px-4 py-3 text-white focus:border-[#26A69A] focus:outline-none transition"
                                       placeholder="+962 X XXX XXXX">
                            </div>

                            <div class="bg-[#0d1f2a] border border-[#1a3a4a] rounded-2xl p-6">
                                <label class="block text-[#26A69A] font-bold mb-2">صورة شخصية / Profile Image</label>
                                <input type="file" name="image" accept="image/*"
                                       class="w-full bg-[#0a1a2a] border border-[#1a3a4a] rounded-xl px-4 py-3 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#26A69A] file:text-white hover:file:bg-[#1e7a6e]">
                                <p class="text-gray-500 text-xs mt-2">PNG, JPG, GIF (Max 2MB)</p>
                            </div>

                            <div class="flex justify-center pt-6">
                                <button type="submit" class="px-10 py-4 bg-gradient-to-r from-[#26A69A] to-[#1e7a6e] text-white rounded-xl font-black text-lg hover:shadow-xl hover:shadow-[#26A69A]/30 transition-all transform hover:scale-105">
                                    <span x-text="language === 'ar' ? 'إرسال الطلب للموافقة' : 'Submit for Approval'"></span> ✦
                                </button>
                            </div>
                        </form>

                    @elseif($business->status === 'pending')
                        <div class="bg-yellow-500/10 border border-yellow-500/30 rounded-2xl p-8 text-center">
                            <div class="text-6xl mb-4">⏳</div>
                            <h3 class="text-2xl font-bold text-yellow-500 mb-3">طلبك قيد المراجعة</h3>
                            <p class="text-gray-400 text-lg">تم إرسال معلوماتك كمساعد سياحي إلى الإدارة للمراجعة.</p>
                            <p class="text-gray-500 mt-2">سيتم إشعارك عند الموافقة على طلبك.</p>
                            <div class="mt-6 p-4 bg-[#0a1a2a] rounded-xl text-right">
                                <p class="text-gray-300"><span class="text-[#26A69A]">الاسم:</span> {{ $business->name }}</p>
                                <p class="text-gray-300 mt-1"><span class="text-[#26A69A]">المدينة:</span> {{ $business->city->name ?? 'N/A' }}</p>
                                <p class="text-gray-300 mt-1"><span class="text-[#26A69A]">تاريخ الإرسال:</span> {{ $business->created_at->format('Y/m/d') }}</p>
                            </div>
                        </div>

                    @elseif($business->status === 'approved')
                        <div class="bg-emerald-500/10 border border-emerald-500/30 rounded-2xl p-8 text-center">
                            <div class="text-6xl mb-4">✅</div>
                            <h3 class="text-2xl font-bold text-emerald-400 mb-3">تم اعتماد طلبك</h3>
                            <p class="text-gray-400">أنت الآن مساعد سياحي معتمد في منصة Wayn.</p>
                            <div class="mt-6 p-4 bg-[#0a1a2a] rounded-xl text-right">
                                <p class="text-gray-300"><span class="text-[#26A69A]">الاسم:</span> {{ $business->name }}</p>
                                <p class="text-gray-300 mt-1"><span class="text-[#26A69A]">المدينة:</span> {{ $business->city->name ?? 'N/A' }}</p>
                                <p class="text-gray-300 mt-1"><span class="text-[#26A69A]">الحالة:</span> معتمد</p>
                            </div>
                        </div>

                    @elseif($business->status === 'rejected')
                        <div class="bg-red-500/10 border border-red-500/30 rounded-2xl p-8 text-center">
                            <div class="text-6xl mb-4">❌</div>
                            <h3 class="text-2xl font-bold text-red-400 mb-3">تم رفض الطلب</h3>
                            <p class="text-gray-400">عذراً، لم تتم الموافقة على طلبك. يرجى مراجعة البيانات وإعادة المحاولة.</p>
                            <form method="POST" action="{{ route('business.resubmit') }}" class="mt-6">
                                @csrf
                                <button type="submit" class="px-6 py-3 bg-[#26A69A] text-white rounded-xl font-bold hover:bg-[#1e7a6e] transition">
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
    function assistantDashboard() {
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

            showToast(message, colorClass = 'bg-[#0d1f2a] border-[#26A69A] text-white') {
                const container = document.getElementById('toast-container');
                const toast = document.createElement('div');
                toast.className = `${colorClass} text-white px-8 py-5 rounded-[2rem] shadow-2xl font-black flex items-center gap-4 transform translate-y-10 opacity-0 transition-all duration-500 border pointer-events-auto`;
                toast.innerHTML = `<span class='text-2xl font-serif text-[#26A69A]'>✦</span> <span class='text-lg'>${message}</span>`;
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