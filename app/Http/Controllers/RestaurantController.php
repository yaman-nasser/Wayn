<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RestaurantProfile;
use App\Models\City;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class RestaurantController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $restaurant = RestaurantProfile::where('user_id', $user->id)->first();
        $cities = City::all();
        
        return view('dashboards.restaurant', compact('restaurant', 'cities'));
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            
            // منع تكرار الطلب
            $exists = RestaurantProfile::where('user_id', $user->id)->first();
            if ($exists) {
                return redirect()->back()->with('error', 'تم إرسال طلبك مسبقاً. يرجى انتظار المراجعة.');
            }

            $request->validate([
                'restaurant_name' => 'required|string|max:255',
                'city_id' => 'required|exists:cities,id',
                'description' => 'nullable|string',
                'phone' => 'nullable|string|max:20',
                'menu_url' => 'nullable|url|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // معالجة الصورة
            $imageUrl = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('restaurants', $filename, 'public');
                $imageUrl = Storage::url($path);
            }

            // إنشاء سجل المطعم
            $restaurant = RestaurantProfile::create([
                'user_id' => $user->id,
                'city_id' => $request->city_id,
                'restaurant_name' => $request->restaurant_name,
                'description' => $request->description,
                'phone' => $request->phone,
                'menu_url' => $request->menu_url,
                'image_url' => $imageUrl,
                'status' => 'pending'
            ]);

            Log::info('Restaurant profile created: ' . $restaurant->id);
            
            return redirect()->back()->with('success', 'تم إرسال طلب المطعم للموافقة. سيتم إشعارك عند الموافقة.');
            
        } catch (\Exception $e) {
            Log::error('RestaurantController error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $restaurant = RestaurantProfile::where('user_id', Auth::id())->findOrFail($id);
            
            $request->validate([
                'restaurant_name' => 'required|string|max:255',
                'city_id' => 'required|exists:cities,id',
                'description' => 'nullable|string',
                'phone' => 'nullable|string|max:20',
                'menu_url' => 'nullable|url|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($request->hasFile('image')) {
                // حذف الصورة القديمة إذا وجدت
                if ($restaurant->image_url) {
                    $oldPath = str_replace('/storage/', '', $restaurant->image_url);
                    Storage::disk('public')->delete($oldPath);
                }
                
                $image = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('restaurants', $filename, 'public');
                $restaurant->image_url = Storage::url($path);
            }

            $restaurant->restaurant_name = $request->restaurant_name;
            $restaurant->city_id = $request->city_id;
            $restaurant->description = $request->description;
            $restaurant->phone = $request->phone;
            $restaurant->menu_url = $request->menu_url;
            $restaurant->status = 'pending'; // إعادة تعيين الحالة إلى pending بعد التعديل
            $restaurant->save();

            return redirect()->back()->with('success', 'تم تحديث معلومات المطعم وإعادة إرسالها للمراجعة.');
            
        } catch (\Exception $e) {
            Log::error('RestaurantController update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function resubmit(Request $request)
    {
        $restaurant = RestaurantProfile::where('user_id', Auth::id())->first();
        
        if ($restaurant && $restaurant->status === 'rejected') {
            $restaurant->update(['status' => 'pending']);
            return redirect()->back()->with('success', 'تم إعادة إرسال الطلب للمراجعة.');
        }

        return redirect()->back()->with('error', 'لا يمكن إعادة إرسال الطلب.');
    }
}