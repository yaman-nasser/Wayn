@php
    use App\Models\BusinessProfile;
    use App\Models\Attraction;
    use App\Models\HiddenGem;
    use App\Models\GuideProfile;
    use App\Models\RestaurantProfile;
    use App\Models\HotelProfile;
    
    // جلب طلبات المطاعم (RestaurantProfile)
    $restaurantRequests = RestaurantProfile::with(['user', 'city'])
        ->where('status', 'pending')
        ->orderBy('created_at', 'desc')
        ->get();
    
    // جلب طلبات الفنادق (HotelProfile)
    $hotelRequests = HotelProfile::with(['user', 'city'])
        ->where('status', 'pending')
        ->orderBy('created_at', 'desc')
        ->get();
    
    // جلب طلبات النشاط التجاري (BusinessProfile - للأدلاء والمساعدين)
    $businessRequests = BusinessProfile::with(['user', 'city'])
        ->where('status', 'pending')
        ->whereIn('type', ['guide', 'assistant'])
        ->orderBy('created_at', 'desc')
        ->get();
    
    // جلب طلبات الأماكن السياحية المعلقة
    $attractionRequests = Attraction::with(['city', 'submitter'])
        ->where('status', 'pending')
        ->orderBy('created_at', 'desc')
        ->get();
    
    // جلب طلبات الأدلاء السياحيين المعلقة (GuideProfile)
    $guideRequests = GuideProfile::with(['user', 'city'])
        ->where('status', 'pending')
        ->orderBy('created_at', 'desc')
        ->get();
    
    // جلب طلبات المكتشفات المخفية المعلقة
    $hiddenGemRequests = HiddenGem::with(['user', 'city'])
        ->where('status', 'pending')
        ->orderBy('created_at', 'desc')
        ->get();
    
    // إحصائيات
    $stats = [
        'pending_restaurants' => $restaurantRequests->count(),
        'pending_hotels' => $hotelRequests->count(),
        'pending_business' => $businessRequests->count(),
        'pending_attractions' => $attractionRequests->count(),
        'pending_guides' => $guideRequests->count(),
        'pending_hidden_gems' => $hiddenGemRequests->count(),
    ];
    
    // دالة للحصول على رابط الصورة
    function getImageUrl($imageUrl, $name) {
        if ($imageUrl && filter_var($imageUrl, FILTER_VALIDATE_URL)) {
            return $imageUrl;
        }
        return 'https://placehold.co/800x400/1a1a1a/F5C518?text=' . urlencode($name);
    }
@endphp

@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-4xl font-black text-white mb-2">طلبات الموافقة</h1>
        <p class="text-gray-400">مراجعة واعتماد المطاعم والفنادق والأماكن السياحية والاكتشافات الجديدة</p>
    </div>

    <!-- Tabs -->
    <div class="flex flex-wrap gap-2 mb-8 border-b border-gray-800 pb-4">
        <button onclick="showTab('restaurants')" id="tab-restaurants" class="px-6 py-2 rounded-xl font-bold transition-all bg-[#F5C518]/20 text-[#F5C518]">
            🍽️ المطاعم ({{ $stats['pending_restaurants'] }})
        </button>
        <button onclick="showTab('hotels')" id="tab-hotels" class="px-6 py-2 rounded-xl font-bold transition-all text-gray-400 hover:text-white">
            🏨 الفنادق ({{ $stats['pending_hotels'] }})
        </button>
        <button onclick="showTab('business')" id="tab-business" class="px-6 py-2 rounded-xl font-bold transition-all text-gray-400 hover:text-white">
            🧭 أدلاء سياحيون ({{ $stats['pending_business'] + $stats['pending_guides'] }})
        </button>
        <button onclick="showTab('attractions')" id="tab-attractions" class="px-6 py-2 rounded-xl font-bold transition-all text-gray-400 hover:text-white">
            🗿 أماكن سياحية ({{ $stats['pending_attractions'] }})
        </button>
        <button onclick="showTab('hidden_gems')" id="tab-hidden_gems" class="px-6 py-2 rounded-xl font-bold transition-all text-gray-400 hover:text-white">
            💎 اكتشافات المواطنين ({{ $stats['pending_hidden_gems'] }})
        </button>
    </div>

    <!-- ============================================ -->
    <!-- Restaurants Tab (المطاعم) -->
    <!-- ============================================ -->
    <div id="restaurants-tab" class="tab-content">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @forelse($restaurantRequests as $restaurant)
            <div id="restaurant-{{ $restaurant->id }}" class="bg-[#121212] border border-[#2a2a2a] rounded-2xl overflow-hidden hover:border-[#F5C518]/50 transition-all">
                <div class="h-48 relative bg-[#1a1a1a]">
                    <img src="{{ getImageUrl($restaurant->image_url, $restaurant->restaurant_name) }}" 
                         class="w-full h-full object-cover"
                         alt="{{ $restaurant->restaurant_name }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#121212] via-transparent to-transparent"></div>
                    <div class="absolute top-4 left-4 px-3 py-1 bg-orange-500 text-white font-black rounded-lg text-xs">
                        🍽️ مطعم
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-black text-white mb-2">{{ $restaurant->restaurant_name }}</h3>
                    <p class="text-gray-400 text-sm mb-4">{{ Str::limit($restaurant->description ?? 'لا يوجد وصف', 100) }}</p>
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <p class="text-gray-500 text-xs">المالك</p>
                            <p class="text-white font-bold text-sm">{{ $restaurant->user->name }}</p>
                            <p class="text-gray-500 text-xs mt-1">{{ $restaurant->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">المدينة</p>
                            <p class="text-white font-bold text-sm">{{ $restaurant->city->name ?? 'غير محدد' }}</p>
                        </div>
                    </div>
                    @if($restaurant->phone)
                    <div class="mb-4">
                        <p class="text-gray-500 text-xs">رقم الهاتف</p>
                        <p class="text-white text-sm">{{ $restaurant->phone }}</p>
                    </div>
                    @endif
                    @if($restaurant->menu_url)
                    <div class="mb-4">
                        <p class="text-gray-500 text-xs">رابط القائمة</p>
                        <a href="{{ $restaurant->menu_url }}" target="_blank" class="text-[#F5C518] text-sm hover:underline">{{ Str::limit($restaurant->menu_url, 40) }}</a>
                    </div>
                    @endif
                    <div class="flex gap-3">
                        <button onclick="processRestaurant({{ $restaurant->id }}, 'approve')" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition">✅ اعتماد</button>
                        <button onclick="processRestaurant({{ $restaurant->id }}, 'reject')" class="flex-1 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white py-3 rounded-xl font-bold transition">❌ رفض</button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full p-20 text-center bg-[#121212] rounded-2xl">
                <div class="text-6xl mb-4">🍽️</div>
                <p class="text-gray-400 text-lg">لا توجد طلبات مطاعم جديدة</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- ============================================ -->
    <!-- Hotels Tab (الفنادق) -->
    <!-- ============================================ -->
    <div id="hotels-tab" class="tab-content hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @forelse($hotelRequests as $hotel)
            <div id="hotel-{{ $hotel->id }}" class="bg-[#121212] border border-[#2a2a2a] rounded-2xl overflow-hidden hover:border-[#F5C518]/50 transition-all">
                <div class="h-48 relative bg-[#1a1a1a]">
                    <img src="{{ getImageUrl($hotel->image_url, $hotel->hotel_name) }}" 
                         class="w-full h-full object-cover"
                         alt="{{ $hotel->hotel_name }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#121212] via-transparent to-transparent"></div>
                    <div class="absolute top-4 left-4 px-3 py-1 bg-blue-500 text-white font-black rounded-lg text-xs">
                        🏨 فندق
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-black text-white mb-2">{{ $hotel->hotel_name }}</h3>
                    <p class="text-gray-400 text-sm mb-4">{{ Str::limit($hotel->description ?? 'لا يوجد وصف', 100) }}</p>
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <p class="text-gray-500 text-xs">المالك</p>
                            <p class="text-white font-bold text-sm">{{ $hotel->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">المدينة</p>
                            <p class="text-white font-bold text-sm">{{ $hotel->city->name ?? 'غير محدد' }}</p>
                        </div>
                    </div>
                    @if($hotel->address)
                    <div class="mb-4">
                        <p class="text-gray-500 text-xs">العنوان</p>
                        <p class="text-white text-sm">{{ $hotel->address }}</p>
                    </div>
                    @endif
                    @if($hotel->phone)
                    <div class="mb-4">
                        <p class="text-gray-500 text-xs">رقم الهاتف</p>
                        <p class="text-white text-sm">{{ $hotel->phone }}</p>
                    </div>
                    @endif
                    @if($hotel->stars)
                    <div class="mb-4">
                        <p class="text-gray-500 text-xs">التقييم</p>
                        <p class="text-yellow-500 text-sm">{{ str_repeat('⭐', $hotel->stars) }}</p>
                    </div>
                    @endif
                    <div class="flex gap-3">
                        <button onclick="processHotel({{ $hotel->id }}, 'approve')" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition">✅ اعتماد</button>
                        <button onclick="processHotel({{ $hotel->id }}, 'reject')" class="flex-1 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white py-3 rounded-xl font-bold transition">❌ رفض</button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full p-20 text-center bg-[#121212] rounded-2xl">
                <div class="text-6xl mb-4">🏨</div>
                <p class="text-gray-400 text-lg">لا توجد طلبات فنادق جديدة</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- ============================================ -->
    <!-- Business Tab (أدلاء سياحيين من BusinessProfile) -->
    <!-- ============================================ -->
    <div id="business-tab" class="tab-content hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @forelse($businessRequests as $business)
            <div id="business-{{ $business->id }}" class="bg-[#121212] border border-[#2a2a2a] rounded-2xl overflow-hidden hover:border-[#F5C518]/50 transition-all">
                <div class="h-48 relative bg-[#1a1a1a]">
                    <img src="{{ getImageUrl($business->image_url, $business->name) }}" 
                         class="w-full h-full object-cover"
                         alt="{{ $business->name }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#121212] via-transparent to-transparent"></div>
                    <div class="absolute top-4 left-4 px-3 py-1 bg-green-500 text-white font-black rounded-lg text-xs">
                        🧭 دليل سياحي
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-black text-white mb-2">{{ $business->name }}</h3>
                    <p class="text-gray-400 text-sm mb-4">{{ Str::limit($business->description ?? 'لا يوجد وصف', 100) }}</p>
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <p class="text-gray-500 text-xs">المالك</p>
                            <p class="text-white font-bold text-sm">{{ $business->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">المدينة</p>
                            <p class="text-white font-bold text-sm">{{ $business->city->name ?? 'غير محدد' }}</p>
                        </div>
                    </div>
                    @if($business->phone)
                    <div class="mb-4">
                        <p class="text-gray-500 text-xs">رقم الهاتف</p>
                        <p class="text-white text-sm">{{ $business->phone }}</p>
                    </div>
                    @endif
                    <div class="flex gap-3">
                        <button onclick="processBusiness({{ $business->id }}, 'approve')" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition">✅ اعتماد</button>
                        <button onclick="processBusiness({{ $business->id }}, 'reject')" class="flex-1 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white py-3 rounded-xl font-bold transition">❌ رفض</button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full p-20 text-center bg-[#121212] rounded-2xl">
                <div class="text-6xl mb-4">🧭</div>
                <p class="text-gray-400 text-lg">لا توجد طلبات أدلاء سياحيين جديدة</p>
            </div>
            @endforelse
        </div>
        
        <!-- GuideProfile Requests -->
        @if($guideRequests->count() > 0)
        <div class="mt-8">
            <h3 class="text-2xl font-bold text-white mb-6">طلبات أدلاء من GuideProfile</h3>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                @foreach($guideRequests as $guide)
                <div id="guide-{{ $guide->id }}" class="bg-[#121212] border border-[#2a2a2a] rounded-2xl overflow-hidden hover:border-[#F5C518]/50 transition-all">
                    <div class="h-48 relative bg-[#1a1a1a]">
                        <img src="{{ getImageUrl($guide->image_url, $guide->user->name) }}" 
                             class="w-full h-full object-cover"
                             alt="{{ $guide->user->name }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#121212] via-transparent to-transparent"></div>
                        <div class="absolute top-4 left-4 px-3 py-1 bg-green-500 text-white font-black rounded-lg text-xs">
                            🧭 دليل سياحي
                        </div>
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
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- ============================================ -->
    <!-- Attractions Tab (أماكن سياحية) -->
    <!-- ============================================ -->
    <div id="attractions-tab" class="tab-content hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @forelse($attractionRequests as $attraction)
            <div id="attraction-{{ $attraction->id }}" class="bg-[#121212] border border-[#2a2a2a] rounded-2xl overflow-hidden hover:border-[#F5C518]/50 transition-all">
                <div class="h-48 relative bg-[#1a1a1a]">
                    <img src="{{ getImageUrl($attraction->image_url, $attraction->name) }}" 
                         class="w-full h-full object-cover"
                         alt="{{ $attraction->name }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#121212] via-transparent to-transparent"></div>
                    <div class="absolute top-4 left-4 px-3 py-1 bg-purple-500 text-white font-black rounded-lg text-xs">
                        🗿 مكان سياحي
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-black text-white mb-1">{{ $attraction->name }}</h3>
                    <h4 class="text-lg text-[#F5C518] mb-2">{{ $attraction->name_ar ?? 'اسم عربي' }}</h4>
                    <p class="text-gray-400 text-sm mb-4">{{ Str::limit($attraction->description ?? 'لا يوجد وصف', 100) }}</p>
                    <div class="flex gap-3">
                        <button onclick="processAttraction({{ $attraction->id }}, 'approve')" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-bold transition">✅ اعتماد</button>
                        <button onclick="processAttraction({{ $attraction->id }}, 'reject')" class="flex-1 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white py-3 rounded-xl font-bold transition">❌ رفض</button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full p-20 text-center bg-[#121212] rounded-2xl">
                <div class="text-6xl mb-4">🗿</div>
                <p class="text-gray-400 text-lg">لا توجد أماكن سياحية قيد المراجعة</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- ============================================ -->
    <!-- Hidden Gems Tab (اكتشافات المواطنين) -->
    <!-- ============================================ -->
    <div id="hidden_gems-tab" class="tab-content hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @forelse($hiddenGemRequests as $gem)
            <div id="gem-{{ $gem->id }}" class="bg-[#121212] border border-[#2a2a2a] rounded-2xl overflow-hidden hover:border-[#F5C518]/50 transition-all">
                <div class="h-48 relative bg-[#1a1a1a]">
                    <img src="{{ getImageUrl($gem->image_url, $gem->name) }}" 
                         class="w-full h-full object-cover"
                         alt="{{ $gem->name }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#121212] via-transparent to-transparent"></div>
                    <div class="absolute top-4 left-4 px-3 py-1 bg-pink-500 text-white font-black rounded-lg text-xs">
                        💎 اكتشاف جديد
                    </div>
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
            <div class="col-span-full p-20 text-center bg-[#121212] rounded-2xl">
                <div class="text-6xl mb-4">💎</div>
                <p class="text-gray-400 text-lg">لا توجد اكتشافات جديدة من المواطنين</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    function showTab(tab) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.getElementById(`${tab}-tab`).classList.remove('hidden');
        
        const buttons = ['restaurants', 'hotels', 'business', 'attractions', 'hidden_gems'];
        buttons.forEach(btn => {
            const btnEl = document.getElementById(`tab-${btn}`);
            if (btn === tab) {
                btnEl.classList.add('bg-[#F5C518]/20', 'text-[#F5C518]');
                btnEl.classList.remove('text-gray-400');
            } else {
                btnEl.classList.remove('bg-[#F5C518]/20', 'text-[#F5C518]');
                btnEl.classList.add('text-gray-400');
            }
        });
    }

    function processRestaurant(id, action) {
        const url = action === 'approve' ? `/admin/restaurant/${id}/approve` : `/admin/restaurant/${id}/reject`;
        processRequest(id, url, 'restaurant');
    }

    function processHotel(id, action) {
        const url = action === 'approve' ? `/admin/hotel/${id}/approve` : `/admin/hotel/${id}/reject`;
        processRequest(id, url, 'hotel');
    }

    function processBusiness(id, action) {
        const url = action === 'approve' ? `/admin/business/${id}/approve` : `/admin/business/${id}/reject`;
        processRequest(id, url, 'business');
    }

    function processGuide(id, action) {
        const url = action === 'approve' ? `/admin/guide/${id}/approve` : `/admin/guide/${id}/reject`;
        processRequest(id, url, 'guide');
    }

    function processAttraction(id, action) {
        const url = action === 'approve' ? `/admin/attraction/${id}/approve` : `/admin/attraction/${id}/reject`;
        processRequest(id, url, 'attraction');
    }

    function processHiddenGem(id, action) {
        const url = action === 'approve' ? `/admin/hidden-gem/${id}/approve` : `/admin/hidden-gem/${id}/reject`;
        processRequest(id, url, 'gem');
    }

    function processRequest(id, url, type) {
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
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast(data.message, 'error');
                if (el) {
                    el.style.opacity = '1';
                    el.style.pointerEvents = 'auto';
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('⚠️ حدث خطأ أثناء معالجة الطلب', 'error');
            if (el) {
                el.style.opacity = '1';
                el.style.pointerEvents = 'auto';
            }
        });
    }

    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `fixed bottom-8 right-8 z-50 px-6 py-3 rounded-xl text-white font-bold ${type === 'success' ? 'bg-emerald-500' : 'bg-red-500'} transform transition-all duration-500 translate-y-20 opacity-0`;
        toast.textContent = message;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.classList.remove('translate-y-20', 'opacity-0');
        }, 100);
        
        setTimeout(() => {
            toast.classList.add('translate-y-20', 'opacity-0');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }
</script>
@endsection