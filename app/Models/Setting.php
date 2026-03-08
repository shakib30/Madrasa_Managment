<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = ['key', 'value'];

    /**
     * Get a setting value by key
     */
    public static function get($key, $default = null)
    {
        $setting = Cache::rememberForever('settings', function () {
            return self::pluck('value', 'key')->toArray();
        });

        return $setting[$key] ?? $default;
    }

    /**
     * Set a setting value
     */
    public static function set($key, $value)
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('settings');
    }

    /**
     * Get all settings as array
     */
    public static function getAll()
    {
        return Cache::rememberForever('settings', function () {
            return self::pluck('value', 'key')->toArray();
        });
    }
}
