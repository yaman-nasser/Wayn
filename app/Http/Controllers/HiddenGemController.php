<?php

namespace App\Http\Controllers;

use App\Models\HiddenGem;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class HiddenGemController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'name_ar' => 'required|string|max:255',
                'city_id' => 'required|exists:cities,id',
                'description' => 'required|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // ✅ المسار الصحيح لتخزين الصور
            $imageUrl = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                
                // استخدام disk('public') للتخزين في storage/app/public
                $path = $image->storeAs('hidden_gems', $filename, 'public');
                $imageUrl = Storage::url($path);
                // النتيجة: /storage/hidden_gems/123456_file.png
            }

            $gem = HiddenGem::create([
                'user_id' => Auth::id(),
                'city_id' => $request->city_id,
                'name' => $request->name,
                'name_ar' => $request->name_ar,
                'description' => $request->description,
                'image_url' => $imageUrl,
                'status' => 'pending'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال المكتشف بنجاح',
                'gem' => $gem
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'يرجى تعبئة جميع الحقول المطلوبة',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('HiddenGem Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }
}