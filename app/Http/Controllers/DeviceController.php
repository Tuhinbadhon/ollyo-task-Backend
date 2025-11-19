<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DeviceController extends Controller
{
    /**
     * Display a listing of all devices.
     */
    public function index(): JsonResponse
    {
        $devices = Device::all();
        return response()->json([
            'success' => true,
            'data' => $devices
        ]);
    }

    /**
     * Store a newly created device in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'required|string|in:light,fan',
            'name' => 'required|string|max:255',
            'settings' => 'required|array',
        ]);

        $device = Device::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Device created successfully',
            'data' => $device
        ], 201);
    }

    /**
     * Display the specified device.
     */
    public function show(string $id): JsonResponse
    {
        $device = Device::find($id);

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $device
        ]);
    }

    /**
     * Update the specified device in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $device = Device::find($id);

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found'
            ], 404);
        }

        $validated = $request->validate([
            'type' => 'sometimes|string|in:light,fan',
            'name' => 'sometimes|string|max:255',
            'settings' => 'sometimes|array',
        ]);

        $device->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Device updated successfully',
            'data' => $device
        ]);
    }

    /**
     * Remove the specified device from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $device = Device::find($id);

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found'
            ], 404);
        }

        $device->delete();

        return response()->json([
            'success' => true,
            'message' => 'Device deleted successfully'
        ]);
    }
}
