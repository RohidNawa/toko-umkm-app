<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PlatformSetting extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Retrieve a platform setting value by key with optional default.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        $settings = Cache::rememberForever('platform_settings', fn () => self::pluck('value', 'key')->toArray());

        return $settings[$key] ?? $default;
    }

    /**
     * Update multiple platform settings at once and clear cache.
     *
     * @param  array<string, mixed>  $data
     */
    public static function setMany(array $data): void
    {
        foreach ($data as $key => $value) {
            self::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value) : (string) $value]
            );
        }

        Cache::forget('platform_settings');
    }

    /**
     * Get the official platform bank accounts for manual bank transfers.
     *
     * @return array<int, array<string, string>>
     */
    public static function getBankAccounts(): array
    {
        $raw = self::getValue('manual_bank_accounts', '[]');

        return json_decode((string) $raw, true) ?: [];
    }
}
