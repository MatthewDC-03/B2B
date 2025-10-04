<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsService
{
    const CACHE_KEY = 'app_settings_cache_v1';
    const TTL = 300; // seconds

    public function get(string $key, $default = null)
    {
        $all = $this->all();
        return $all[$key] ?? $default;
    }

    public function set(string $key, $value, string $type = 'string')
    {
        $setting = Setting::updateOrCreate(['key' => $key], [
            'value' => is_array($value) ? json_encode($value) : (string)$value,
            'type' => $type,
        ]);
        Cache::forget(self::CACHE_KEY);
        return $setting;
    }

    public function all(): array
    {
        return Cache::remember(self::CACHE_KEY, self::TTL, function () {
            $pairs = [];
            foreach (Setting::all() as $row) {
                $val = $row->value;
                if ($row->type === 'json') {
                    $decoded = json_decode($val, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $val = $decoded;
                    }
                }
                $pairs[$row->key] = $val;
            }
            return $pairs;
        });
    }
}
