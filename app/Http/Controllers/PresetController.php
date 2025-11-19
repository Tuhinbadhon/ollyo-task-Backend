<?php

namespace App\Http\Controllers;

use App\Models\Preset;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PresetController extends Controller
{
    /**
     * Display a listing of all presets.
     */
    public function index(): JsonResponse
    {
        $presets = Preset::all();
        return response()->json([
            'success' => true,
            'data' => $presets
        ]);
    }

    /**
     * Store a newly created preset in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'devices' => 'required|array',
            'devices.*.type' => 'required|string|in:light,fan',
            'devices.*.name' => 'required|string',
            'devices.*.settings' => 'required|array',
        ]);

        $preset = Preset::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Preset created successfully',
            'data' => $preset
        ], 201);
    }

    /**
     * Display the specified preset.
     */
    public function show(string $id): JsonResponse
    {
        $preset = Preset::find($id);

        if (!$preset) {
            return response()->json([
                'success' => false,
                'message' => 'Preset not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $preset
        ]);
    }

    /**
     * Update the specified preset in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $preset = Preset::find($id);

        if (!$preset) {
            return response()->json([
                'success' => false,
                'message' => 'Preset not found'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'devices' => 'sometimes|array',
            'devices.*.type' => 'sometimes|string|in:light,fan',
            'devices.*.name' => 'sometimes|string',
            'devices.*.settings' => 'sometimes|array',
        ]);

        $preset->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Preset updated successfully',
            'data' => $preset
        ]);
    }

    /**
     * Remove the specified preset from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $preset = Preset::find($id);

        if (!$preset) {
            return response()->json([
                'success' => false,
                'message' => 'Preset not found'
            ], 404);
        }

        $preset->delete();

        return response()->json([
            'success' => true,
            'message' => 'Preset deleted successfully'
        ]);
    }
}
