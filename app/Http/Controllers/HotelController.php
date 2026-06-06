<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HotelProfile;
use App\Models\City;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class HotelController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $hotel = HotelProfile::where('user_id', $user->id)->first();
        $cities = City::all();
        
        return view('dashboards.hotel', compact('hotel', 'cities'));
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            
            // منع تكرار الطلب
            $exists = HotelProfile::where('user_id', $user->id)->first();
            if ($exists) {
                return redirect()->back()->with('error', 'تم إرسال طلبك مسبقاً. يرجى انتظار المراجعة.');
            }

            $request->validate([
                'hotel_name' => 'required|string|max:255',
                'city_id' => 'required|exists:cities,id',
                'description' => 'nullable|string',
                'address' => 'nullable|string|max:500',
                'phone' => 'nullable|string|max:20',
                'stars' => 'nullable|integer|min:1|max:5',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // معالجة الصورة
            $imageUrl = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('hotels', $filename, 'public');
                $imageUrl = Storage::url($path);
            }

            // إنشاء سجل الفندق
            $hotel = HotelProfile::create([
                'user_id' => $user->id,
                'city_id' => $request->city_id,
                'hotel_name' => $request->hotel_name,
                'description' => $request->description,
                'address' => $request->address,
                'phone' => $request->phone,
                'stars' => $request->stars ?? 3,
                'image_url' => $imageUrl,
                'status' => 'pending'
            ]);

            Log::info('Hotel profile created: ' . $hotel->id);
            
            return redirect()->back()->with('success', 'تم إرسال طلب الفندق للموافقة. سيتم إشعارك عند الموافقة.');
            
        } catch (\Exception $e) {
            Log::error('HotelController error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $hotel = HotelProfile::where('user_id', Auth::id())->findOrFail($id);
            
            $request->validate([
                'hotel_name' => 'required|string|max:255',
                'city_id' => 'required|exists:cities,id',
                'description' => 'nullable|string',
                'address' => 'nullable|string|max:500',
                'phone' => 'nullable|string|max:20',
                'stars' => 'nullable|integer|min:1|max:5',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($request->hasFile('image')) {
                if ($hotel->image_url) {
                    $oldPath = str_replace('/storage/', '', $hotel->image_url);
                    Storage::disk('public')->delete($oldPath);
                }
                
                $image = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('hotels', $filename, 'public');
                $hotel->image_url = Storage::url($path);
            }

            $hotel->hotel_name = $request->hotel_name;
            $hotel->city_id = $request->city_id;
            $hotel->description = $request->description;
            $hotel->address = $request->address;
            $hotel->phone = $request->phone;
            $hotel->stars = $request->stars ?? $hotel->stars;
            $hotel->status = 'pending';
            $hotel->save();

            return redirect()->back()->with('success', 'تم تحديث معلومات الفندق وإعادة إرسالها للمراجعة.');
            
        } catch (\Exception $e) {
            Log::error('HotelController update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function resubmit(Request $request)
    {
        $hotel = HotelProfile::where('user_id', Auth::id())->first();
        
        if ($hotel && $hotel->status === 'rejected') {
            $hotel->update(['status' => 'pending']);
            return redirect()->back()->with('success', 'تم إعادة إرسال الطلب للمراجعة.');
        }

        return redirect()->back()->with('error', 'لا يمكن إعادة إرسال الطلب.');
    }
}