<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GuideProfile;
use App\Models\City;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class GuideController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $guide = GuideProfile::where('user_id', $user->id)->first();
        $cities = City::all();
        
        return view('dashboards.guide', compact('guide', 'cities'));
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            
            // منع تكرار الطلب
            $exists = GuideProfile::where('user_id', $user->id)->first();
            if ($exists) {
                return redirect()->back()->with('error', 'تم إرسال طلبك مسبقاً. يرجى انتظار المراجعة.');
            }

            $request->validate([
                'city_id' => 'required|exists:cities,id',
                'bio' => 'required|string',
                'languages' => 'required|string',
                'price_per_day' => 'nullable|numeric',
                'phone' => 'nullable|string|max:20',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // معالجة الصورة
            $imageUrl = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('guides', $filename, 'public');
                $imageUrl = Storage::url($path);
            }

            // إنشاء سجل الدليل السياحي
            $guide = GuideProfile::create([
                'user_id' => $user->id,
                'city_id' => $request->city_id,
                'bio' => $request->bio,
                'languages' => $request->languages,
                'price_per_day' => $request->price_per_day,
                'phone' => $request->phone,
                'image_url' => $imageUrl,
                'status' => 'pending',
                'availability' => true
            ]);

            Log::info('Guide profile created: ' . $guide->id);
            
            return redirect()->back()->with('success', 'تم إرسال طلب الدليل السياحي للموافقة. سيتم إشعارك عند الموافقة.');
            
        } catch (\Exception $e) {
            Log::error('GuideController error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $guide = GuideProfile::where('user_id', Auth::id())->findOrFail($id);
            
            $request->validate([
                'city_id' => 'required|exists:cities,id',
                'bio' => 'required|string',
                'languages' => 'required|string',
                'price_per_day' => 'nullable|numeric',
                'phone' => 'nullable|string|max:20',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($request->hasFile('image')) {
                if ($guide->image_url) {
                    $oldPath = str_replace('/storage/', '', $guide->image_url);
                    Storage::disk('public')->delete($oldPath);
                }
                
                $image = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('guides', $filename, 'public');
                $guide->image_url = Storage::url($path);
            }

            $guide->city_id = $request->city_id;
            $guide->bio = $request->bio;
            $guide->languages = $request->languages;
            $guide->price_per_day = $request->price_per_day;
            $guide->phone = $request->phone;
            $guide->status = 'pending';
            $guide->save();

            return redirect()->back()->with('success', 'تم تحديث معلومات الدليل السياحي وإعادة إرسالها للمراجعة.');
            
        } catch (\Exception $e) {
            Log::error('GuideController update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function resubmit(Request $request)
    {
        $guide = GuideProfile::where('user_id', Auth::id())->first();
        
        if ($guide && $guide->status === 'rejected') {
            $guide->update(['status' => 'pending']);
            return redirect()->back()->with('success', 'تم إعادة إرسال الطلب للمراجعة.');
        }

        return redirect()->back()->with('error', 'لا يمكن إعادة إرسال الطلب.');
    }
}