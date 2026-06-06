<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BusinessProfile;
use App\Models\City;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BusinessController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        
        $allowedTypes = ['hotel', 'restaurant', 'guide', 'assistant'];
        if(!in_array($user->role, $allowedTypes)) {
            return redirect()->back()->with('error', 'نوع الحساب غير مسموح له بإضافة نشاط تجاري.');
        }
        
        $cities = City::all();
        $business = BusinessProfile::where('user_id', $user->id)->first();
        
        return view('business.register', compact('cities', 'business'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        $allowedTypes = ['hotel', 'restaurant', 'guide', 'assistant'];
        if(!in_array($user->role, $allowedTypes)) {
            return redirect()->back()->with('error', 'نوع الحساب غير مسموح له بإضافة نشاط تجاري.');
        }

        $exists = BusinessProfile::where('user_id', $user->id)->first();

        if ($exists) {
            return redirect()->back()->with('error', 'تم إرسال طلبك مسبقاً. يرجى انتظار المراجعة.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // ✅ المسار الصحيح لتخزين الصور
        $imageUrl = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            
            // استخدام disk('public') للتخزين
            $path = $image->storeAs('business', $filename, 'public');
            $imageUrl = Storage::url($path);
        }

        $business = BusinessProfile::create([
            'user_id' => $user->id,
            'city_id' => $request->city_id,
            'type' => $user->role,
            'name' => $request->name,
            'description' => $request->description,
            'address' => $request->address,
            'phone' => $request->phone,
            'image_url' => $imageUrl,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'تم إرسال الطلب للموافقة. سيتم إشعارك عند الموافقة.');
    }

    public function resubmit(Request $request)
    {
        $business = BusinessProfile::where('user_id', Auth::id())->first();
        
        if ($business && $business->status === 'rejected') {
            $business->update(['status' => 'pending']);
            return redirect()->back()->with('success', 'تم إعادة إرسال الطلب للمراجعة.');
        }

        return redirect()->back()->with('error', 'لا يمكن إعادة إرسال الطلب.');
    }
}