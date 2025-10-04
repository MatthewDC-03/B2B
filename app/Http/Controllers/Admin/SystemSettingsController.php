<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Models\AdminAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SystemSettingsController extends Controller
{
    /**
     * Display system settings
     */
    public function index()
    {
        $settings = SystemSetting::orderBy('group')->orderBy('key')->get()->groupBy('group');

        return view('dashboard.admin.settings.system', compact('settings'));
    }

    /**
     * Update system settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
            'settings.*.key' => 'required|string',
            'settings.*.value' => 'nullable',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->input('settings') as $settingData) {
                $setting = SystemSetting::where('key', $settingData['key'])->first();
                
                if ($setting) {
                    $oldValue = $setting->value;
                    $newValue = $settingData['value'];

                    $setting->value = $newValue;
                    $setting->save();

                    // Logging handled by SystemSettingObserver
                }
            }

            // Clear settings cache
            SystemSetting::clearCache();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Settings updated successfully.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update settings: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new setting
     */
    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|string|unique:system_settings,key',
            'value' => 'nullable|string',
            'type' => 'required|in:string,boolean,integer,json',
            'group' => 'required|string',
            'description' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $setting = SystemSetting::create($request->all());

            // Logging handled by SystemSettingObserver

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Setting created successfully.',
                'setting' => $setting,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create setting: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a setting
     */
    public function destroy($id)
    {
        $setting = SystemSetting::findOrFail($id);

        DB::beginTransaction();
        try {
            // Logging handled by SystemSettingObserver
            $setting->delete();

            // Clear settings cache
            SystemSetting::clearCache();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Setting deleted successfully.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete setting: ' . $e->getMessage(),
            ], 500);
        }
    }
}
