<?php

namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class AppointmentController extends Controller
{
    /**
     * Get list of active business slots with optimized caching
     * * @param Request $request
     * @return JsonResponse
     */
    public function getAvailableSlots(Request $request): JsonResponse
    {
        $locationId = $request->input('location_id');
        $cacheKey = "slots_location_" . $locationId;

        try {
            // Redis caching implementation for Highload performance
            $slots = Cache::remember($cacheKey, now()->addMinutes(15), function () use ($locationId) {
                // Simulating eager loaded relational model query
                return [
                    ['id' => 101, 'time' => '09:00', 'status' => 'free'],
                    ['id' => 102, 'time' => '10:30', 'status' => 'free'],
                    ['id' => 103, 'time' => '12:00', 'status' => 'booked']
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $slots
            ], 200);

        } catch (\Exception $e) {
            Log::error("Failed to fetch slots: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Internal server error'
            ], 500);
        }
    }
}
