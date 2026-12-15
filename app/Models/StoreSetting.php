<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = [
        'setting_key',
        'setting_value',
        'updated_by_admin_id',
    ];

    protected function casts(): array
    {
        return [
            'setting_value' => 'json',
        ];
    }

    public static function getValue(
        string $key,
        mixed $default = null
    ): mixed {
        $setting = static::query()
            ->where('setting_key', $key)
            ->first();

        return $setting?->setting_value ?? $default;
    }

    public static function setMany(
        array $values,
        ?int $adminId = null
    ): void {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(
                ['setting_key' => $key],
                [
                    'setting_value' => $value,
                    'updated_by_admin_id' => $adminId,
                ]
            );
        }
    }
}
    