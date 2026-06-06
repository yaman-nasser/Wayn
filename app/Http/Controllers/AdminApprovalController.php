<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use App\Models\Attraction;
use App\Models\HiddenGem;
use App\Models\GuideProfile;
use App\Models\RestaurantProfile;
use App\Models\HotelProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminApprovalController extends Controller
{
    // ========================================
    // Admin Approvals Index
    // ========================================
    
    public function index()
    {
        // طلبات المطاعم (RestaurantProfile)
        $restaurantRequests = RestaurantProfile::with(['user', 'city'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // طلبات الفنادق (HotelProfile)
        $hotelRequests = HotelProfile::with(['user', 'city'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // طلبات النشاط التجاري (BusinessProfile - للأدلاء والمساعدين)
        $businessRequests = BusinessProfile::with(['user', 'city'])
            ->where('status', 'pending')
            ->whereIn('type', ['guide', 'assistant'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // طلبات الأماكن السياحية (Attractions)
        $attractionRequests = Attraction::with(['city', 'submitter'])
            ->where('status', 'pending')
            ->latest()
            ->get();
        
        // طلبات الأدلاء السياحيين (GuideProfile)
        $guideRequests = GuideProfile::with(['user', 'city'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // طلبات المكتشفات المخفية (Hidden Gems)
        $hiddenGemRequests = HiddenGem::with(['user', 'city'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // إحصائيات
        $stats = [
            'total_restaurants' => RestaurantProfile::count(),
            'pending_restaurants' => $restaurantRequests->count(),
            'total_hotels' => HotelProfile::count(),
            'pending_hotels' => $hotelRequests->count(),
            'total_business' => BusinessProfile::count(),
            'pending_business' => $businessRequests->count(),
            'total_attractions' => Attraction::count(),
            'pending_attractions' => $attractionRequests->count(),
            'total_guides' => GuideProfile::count(),
            'pending_guides' => $guideRequests->count(),
            'total_hidden_gems' => HiddenGem::count(),
            'pending_hidden_gems' => $hiddenGemRequests->count(),
        ];
        
        return view('admin.approvals', compact(
            'restaurantRequests',
            'hotelRequests',
            'businessRequests',
            'attractionRequests', 
            'guideRequests',
            'hiddenGemRequests', 
            'stats'
        ));
    }

    // ========================================
    // Restaurant Approvals (موافقات المطاعم)
    // ========================================

    public function approveRestaurant($id)
    {
        try {
            $restaurant = RestaurantProfile::findOrFail($id);
            $restaurant->status = 'approved';
            $restaurant->save();
            
            Log::info('Restaurant approved: ' . $restaurant->restaurant_name);
            
            return response()->json([
                'success' => true,
                'message' => '✅ تم اعتماد المطعم "' . $restaurant->restaurant_name . '" بنجاح'
            ]);
        } catch (\Exception $e) {
            Log::error('Error approving restaurant: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejectRestaurant($id)
    {
        try {
            $restaurant = RestaurantProfile::findOrFail($id);
            $restaurant->status = 'rejected';
            $restaurant->save();
            
            Log::info('Restaurant rejected: ' . $restaurant->restaurant_name);
            
            return response()->json([
                'success' => true,
                'message' => '❌ تم رفض المطعم "' . $restaurant->restaurant_name . '"'
            ]);
        } catch (\Exception $e) {
            Log::error('Error rejecting restaurant: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========================================
    // Hotel Approvals (موافقات الفنادق)
    // ========================================

    public function approveHotel($id)
    {
        try {
            $hotel = HotelProfile::findOrFail($id);
            $hotel->status = 'approved';
            $hotel->save();
            
            Log::info('Hotel approved: ' . $hotel->hotel_name);
            
            return response()->json([
                'success' => true,
                'message' => '✅ تم اعتماد الفندق "' . $hotel->hotel_name . '" بنجاح'
            ]);
        } catch (\Exception $e) {
            Log::error('Error approving hotel: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejectHotel($id)
    {
        try {
            $hotel = HotelProfile::findOrFail($id);
            $hotel->status = 'rejected';
            $hotel->save();
            
            Log::info('Hotel rejected: ' . $hotel->hotel_name);
            
            return response()->json([
                'success' => true,
                'message' => '❌ تم رفض الفندق "' . $hotel->hotel_name . '"'
            ]);
        } catch (\Exception $e) {
            Log::error('Error rejecting hotel: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========================================
    // Business Approvals (أدلاء من BusinessProfile)
    // ========================================

    public function approveBusiness($id)
    {
        try {
            $business = BusinessProfile::findOrFail($id);
            $business->status = 'approved';
            $business->save();
            
            Log::info('Business approved: ' . $business->name);
            
            return response()->json([
                'success' => true,
                'message' => '✅ تم اعتماد الدليل السياحي "' . $business->name . '" بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejectBusiness($id)
    {
        try {
            $business = BusinessProfile::findOrFail($id);
            $business->status = 'rejected';
            $business->save();
            
            return response()->json([
                'success' => true,
                'message' => '❌ تم رفض الدليل السياحي "' . $business->name . '"'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========================================
    // Guide Approvals (أدلاء من GuideProfile)
    // ========================================
    
    public function approveGuide($id)
    {
        try {
            $guide = GuideProfile::findOrFail($id);
            $guide->status = 'approved';
            $guide->save();
            
            Log::info('Guide approved: ' . $guide->user->name);
            
            return response()->json([
                'success' => true,
                'message' => '✅ تم اعتماد الدليل السياحي "' . $guide->user->name . '" بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejectGuide($id)
    {
        try {
            $guide = GuideProfile::findOrFail($id);
            $guide->status = 'rejected';
            $guide->save();
            
            return response()->json([
                'success' => true,
                'message' => '❌ تم رفض الدليل السياحي "' . $guide->user->name . '"'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========================================
    // Attraction Approvals (أماكن سياحية)
    // ========================================

    public function approveAttraction($id)
    {
        try {
            $attraction = Attraction::findOrFail($id);
            $attraction->status = 'approved';
            $attraction->save();
            
            Log::info('Attraction approved: ' . $attraction->name);
            
            return response()->json([
                'success' => true,
                'message' => '✅ تم اعتماد المكان السياحي "' . $attraction->name . '" بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejectAttraction($id)
    {
        try {
            $attraction = Attraction::findOrFail($id);
            $attraction->status = 'rejected';
            $attraction->save();
            
            return response()->json([
                'success' => true,
                'message' => '❌ تم رفض المكان السياحي "' . $attraction->name . '"'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========================================
    // Hidden Gem Approvals (اكتشافات المواطنين)
    // ========================================

    public function approveHiddenGem($id)
    {
        try {
            $gem = HiddenGem::findOrFail($id);
            $gem->status = 'approved';
            $gem->save();
            
            Log::info('Hidden gem approved: ' . $gem->name);
            
            return response()->json([
                'success' => true,
                'message' => '✅ تم اعتماد المكتشف "' . $gem->name . '" بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejectHiddenGem($id)
    {
        try {
            $gem = HiddenGem::findOrFail($id);
            $gem->status = 'rejected';
            $gem->save();
            
            return response()->json([
                'success' => true,
                'message' => '❌ تم رفض المكتشف "' . $gem->name . '"'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

       

   // ========================================
// Store Attraction (إضافة معلم سياحي من الأدمن)
// ========================================

public function storeAttraction(Request $request)
{
    try {
        Log::info('Store attraction request received', $request->all());
        
        $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id',
            'description' => 'required|string|min:10',
            'type' => 'nullable|string',
            'entry_fee' => 'nullable|numeric',
            'wiki_title' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('attractions', $filename, 'public');
            $imageUrl = Storage::url($path);
            Log::info('Image uploaded: ' . $imageUrl);
        }

        $attraction = Attraction::create([
            'city_id' => $request->city_id,
            'submitter_id' => Auth::id(),
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'description' => $request->description,
            'type' => $request->type ?? 'historical',
            'entry_fee' => $request->entry_fee,
            'wiki_title' => $request->wiki_title,
            'image_url' => $imageUrl,
            'status' => 'approved'
        ]);

        Log::info('Attraction added by admin: ID ' . $attraction->id);

        return response()->json([
            'success' => true,
            'message' => '✅ تم إضافة المعلم السياحي بنجاح',
            'attraction' => $attraction
        ]);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::error('Validation error: ' . json_encode($e->errors()));
        return response()->json([
            'success' => false,
            'message' => 'يرجى تعبئة جميع الحقول المطلوبة بشكل صحيح',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        Log::error('Error storing attraction: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => '❌ حدث خطأ: ' . $e->getMessage()
        ], 500);
    }
}


}