<?php
// app/Services/SettingService.php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    private const CACHE_KEY = 'settings:all';

    // DB-তে সেভ করা সব মান (cache সহ)
    private function stored(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, function () {
                return Setting::pluck('value', 'key')->toArray();
            });
        } catch (\Throwable $e) {
            // migrate চলার সময় টেবিল না থাকলে crash করবে না
            return [];
        }
    }

    // config থেকে একটা setting-এর সংজ্ঞা
    private function definition(string $key): ?array
    {
        foreach (config('site_settings') as $group) {
            if (isset($group['fields'][$key])) {
                return $group['fields'][$key];
            }
        }
        return null;
    }

    public function groupOf(string $key): ?string
    {
        foreach (config('site_settings') as $name => $group) {
            if (isset($group['fields'][$key])) return $name;
        }
        return null;
    }

     public function get(string $key, mixed $default = null): mixed
    {
        $def    = $this->definition($key);
        $stored = $this->stored();

        $value = (array_key_exists($key, $stored) && $stored[$key] !== null)
            ? $stored[$key]
            : ($def['default'] ?? $default);

        return $this->cast($value, $def['type'] ?? 'text');
    }

    public function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            $group = $this->groupOf($key);
            if (!$group) continue; // config-এ নেই এমন key সেভ হবে না

            Setting::updateOrCreate(
                ['key' => $key],
                ['group' => $group, 'value' => $value]
            );
        }

        Cache::forget(self::CACHE_KEY);
    }
}