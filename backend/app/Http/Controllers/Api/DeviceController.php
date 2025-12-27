<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserDevice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'fcm_token' => 'required|string',
            'platform' => 'required|in:android,ios',
        ]);

        $user = $request->user();

        $device = UserDevice::where('fcm_token', $request->fcm_token)->first();

        if ($device) {
            if ($device->user_id !== $user->id) {
                $device->update([
                    'user_id' => $user->id,
                    'platform' => $request->platform,
                    'is_active' => true,
                    'last_used_at' => now(),
                ]);
            } else {
                $device->update([
                    'platform' => $request->platform,
                    'is_active' => true,
                    'last_used_at' => now(),
                ]);
            }
        } else {
            $device = UserDevice::create([
                'user_id' => $user->id,
                'fcm_token' => $request->fcm_token,
                'platform' => $request->platform,
                'is_active' => true,
                'last_used_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Device registered successfully',
            'data' => [
                'device' => $device,
            ],
        ], 201);
    }

    public function unregister(Request $request): JsonResponse
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $user = $request->user();

        $device = UserDevice::where('fcm_token', $request->fcm_token)
            ->where('user_id', $user->id)
            ->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found',
            ], 404);
        }

        $device->deactivate();

        return response()->json([
            'success' => true,
            'message' => 'Device unregistered successfully',
        ]);
    }

    public function list(Request $request): JsonResponse
    {
        $user = $request->user();

        $devices = UserDevice::where('user_id', $user->id)
            ->orderBy('last_used_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'devices' => $devices,
            ],
        ]);
    }

    public function updateNotificationPreferences(Request $request): JsonResponse
    {
        $request->validate([
            'notifications_enabled' => 'nullable|boolean',
            'order_notifications' => 'nullable|boolean',
            'campaign_notifications' => 'nullable|boolean',
            'promotional_notifications' => 'nullable|boolean',
        ]);

        $user = $request->user();

        $user->update($request->only([
            'notifications_enabled',
            'order_notifications',
            'campaign_notifications',
            'promotional_notifications',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Notification preferences updated successfully',
            'data' => [
                'preferences' => [
                    'notifications_enabled' => $user->notifications_enabled,
                    'order_notifications' => $user->order_notifications,
                    'campaign_notifications' => $user->campaign_notifications,
                    'promotional_notifications' => $user->promotional_notifications,
                ],
            ],
        ]);
    }

    public function getNotificationPreferences(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'preferences' => [
                    'notifications_enabled' => $user->notifications_enabled,
                    'order_notifications' => $user->order_notifications,
                    'campaign_notifications' => $user->campaign_notifications,
                    'promotional_notifications' => $user->promotional_notifications,
                ],
            ],
        ]);
    }
}
