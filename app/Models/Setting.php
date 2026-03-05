<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['group', 'key', 'value', 'type'];

    public static function get(string $dotKey, $default = null)
    {
        [$group, $key] = explode('.', $dotKey, 2);

        $settings = Cache::remember('settings.all', 3600, function () {
            return static::all()->groupBy('group');
        });

        return $settings->get($group)?->firstWhere('key', $key)?->value ?? $default;
    }

    public static function set(string $dotKey, $value): void
    {
        [$group, $key] = explode('.', $dotKey, 2);

        static::updateOrCreate(
            ['group' => $group, 'key' => $key],
            ['value' => $value]
        );

        Cache::forget('settings.all');
    }

    public static function getGroup(string $group)
    {
        $settings = Cache::remember('settings.all', 3600, function () {
            return static::all()->groupBy('group');
        });

        return $settings->get($group) ?? collect();
    }
}
