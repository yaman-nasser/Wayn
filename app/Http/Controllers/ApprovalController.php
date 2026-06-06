<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use App\Models\Attraction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ApprovalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    // عرض صفحة الموافقات
    public function index()
    {
        $businessRequests = BusinessProfile::with(['user', 'city'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $attractionRequests = Attraction::with(['city', 'submitter'])
            ->where('status', 'pending')
            ->latest()
            ->get();
        
        $stats = [
            'total_business' => BusinessProfile::count(),
            'pending_business' => BusinessProfile::where('status', 'pending')->count(),
            'approved_business' => BusinessProfile::where('status', 'approved')->count(),
            'rejected_business' => BusinessProfile::where('status', 'rejected')->count(),
            'total_attractions' => Attraction::count(),
            'pending_attractions' => Attraction::where('status', 'pending')->count(),
            'approved_attractions' => Attraction::where('status', 'approved')->count(),
        ];
        
        return view('admin.approvals', compact('businessRequests', 'attractionRequests', 'stats'));
    }

    // ========================================
    // Business Approvals (موافقات النشاط التجاري)
    // ========================================
    
    public function approveBusiness($id)
    {
        try {
            Log::info('Approving business: ' . $id);
            
            $business = BusinessProfile::findOrFail($id);
            $business->status = 'approved';
            $business->save();
            
            Log::info('Business approved successfully: ' . $business->name);
            
            return response()->json([
                'success' => true,
                'message' => '✅ تم اعتماد النشاط التجاري "' . $business->name . '" بنجاح'
            ]);
        } catch (\Exception $e) {
            Log::error('Error approving business: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => '❌ حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejectBusiness($id)
    {
        try {
            Log::info('Rejecting business: ' . $id);
            
            $business = BusinessProfile::findOrFail($id);
            $business->status = 'rejected';
            $business->save();
            
            Log::info('Business rejected successfully: ' . $business->name);
            
            return response()->json([
                'success' => true,
                'message' => '❌ تم رفض النشاط التجاري "' . $business->name . '"'
            ]);
        } catch (\Exception $e) {
            Log::error('Error rejecting business: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => '❌ حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========================================
    // Attraction Approvals (موافقات الأماكن السياحية)
    // ========================================

    public function approveAttraction($id)
    {
        try {
            Log::info('Approving attraction: ' . $id);
            
            $attraction = Attraction::findOrFail($id);
            $attraction->status = 'approved';
            $attraction->save();
            
            Log::info('Attraction approved successfully: ' . $attraction->name);
            
            return response()->json([
                'success' => true,
                'message' => '✅ تم اعتماد المكان السياحي "' . $attraction->name . '" بنجاح'
            ]);
        } catch (\Exception $e) {
            Log::error('Error approving attraction: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => '❌ حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejectAttraction($id)
    {
        try {
            Log::info('Rejecting attraction: ' . $id);
            
            $attraction = Attraction::findOrFail($id);
            $attraction->status = 'rejected';
            $attraction->save();
            
            Log::info('Attraction rejected successfully: ' . $attraction->name);
            
            return response()->json([
                'success' => true,
                'message' => '❌ تم رفض المكان السياحي "' . $attraction->name . '"'
            ]);
        } catch (\Exception $e) {
            Log::error('Error rejecting attraction: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => '❌ حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========================================
    // Legacy methods for backward compatibility
    // ========================================
    
    public function approve($id)
    {
        return $this->approveAttraction($id);
    }

    public function reject($id)
    {
        return $this->rejectAttraction($id);
    }
}