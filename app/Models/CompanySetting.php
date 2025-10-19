<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'key',
        'value',
    ];

    /**
     * Get the company that owns the setting.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Scope a query to only include settings for a specific company.
     */
    public function scopeForCompany($query, int $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    /**
     * Scope a query to only include settings with a specific key.
     */
    public function scopeWithKey($query, string $key)
    {
        return $query->where('key', $key);
    }

    /**
     * Get a setting value for a company.
     */
    public static function getValue(int $companyId, string $key, $default = null)
    {
        $setting = self::where('company_id', $companyId)
                      ->where('key', $key)
                      ->first();

        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value for a company.
     */
    public static function setValue(int $companyId, string $key, $value): self
    {
        return self::updateOrCreate(
            [
                'company_id' => $companyId,
                'key' => $key,
            ],
            [
                'value' => $value,
            ]
        );
    }

    /**
     * Get all settings for a company as an array.
     */
    public static function getAllForCompany(int $companyId): array
    {
        return self::where('company_id', $companyId)
                  ->pluck('value', 'key')
                  ->toArray();
    }

    /**
     * Set multiple settings for a company.
     */
    public static function setMultiple(int $companyId, array $settings): void
    {
        foreach ($settings as $key => $value) {
            self::setValue($companyId, $key, $value);
        }
    }

    /**
     * Delete a setting for a company.
     */
    public static function deleteSetting(int $companyId, string $key): bool
    {
        return self::where('company_id', $companyId)
                  ->where('key', $key)
                  ->delete() > 0;
    }

    /**
     * Check if a setting exists for a company.
     */
    public static function exists(int $companyId, string $key): bool
    {
        return self::where('company_id', $companyId)
                  ->where('key', $key)
                  ->exists();
    }
}