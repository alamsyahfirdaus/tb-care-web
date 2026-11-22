<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class LandingSetting extends Model
{
    use HasFactory;

    protected $table = 'landing_settings';

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    /**
     * Ambil nilai setting berdasarkan key (didukung cache).
     */
    public static function get(string $key, $default = null)
    {
        return Cache::rememberForever("landing_setting_{$key}", function () use ($key, $default) {
            try {
                $setting = static::where('key', $key)->first();
                return $setting ? $setting->value : $default;
            } catch (\Exception $e) {
                return $default;
            }
        });
    }

    /**
     * Simpan / perbarui setting berdasarkan key dan bersihkan cache.
     */
    public static function set(string $key, $value, string $group = 'general'): void
    {
        static::updateOrInsert(
            ['key' => $key],
            ['value' => $value, 'group' => $group, 'updated_at' => now(), 'created_at' => now()]
        );
        Cache::forget("landing_setting_{$key}");
        Cache::forget('landing_settings_all');
        Cache::forget("landing_settings_group_{$group}");
    }

    /**
     * Ambil seluruh setting dalam grup tertentu sebagai array key => value.
     */
    public static function getGroup(string $group): array
    {
        return Cache::rememberForever("landing_settings_group_{$group}", function () use ($group) {
            try {
                return static::where('group', $group)->pluck('value', 'key')->toArray();
            } catch (\Exception $e) {
                return [];
            }
        });
    }

    /**
     * Ambil seluruh setting sebagai associative array key => value.
     */
    public static function allAsArray(): array
    {
        return Cache::rememberForever('landing_settings_all', function () {
            try {
                return static::all()->pluck('value', 'key')->toArray();
            } catch (\Exception $e) {
                return [];
            }
        });
    }
}
