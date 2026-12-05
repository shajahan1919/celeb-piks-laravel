<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $table = 'site_settings';

    protected $fillable = [
        'key',
        'value',
        'type',
    ];

    public static function getValue(
        string $key,
        mixed $default = null
    ): mixed {
        $setting = static::query()
            ->where('key', $key)
            ->first();

        if (! $setting) {
            return $default;
        }

        return static::castValue(
            $setting->value,
            $setting->type,
            $default
        );
    }

    public static function setValue(
        string $key,
        mixed $value,
        string $type = 'text'
    ): static {
        return static::query()->updateOrCreate(
            [
                'key' => $key,
            ],
            [
                'value' => static::prepareValue(
                    $value,
                    $type
                ),
                'type' => $type,
            ]
        );
    }

    protected static function castValue(
        mixed $value,
        string $type,
        mixed $default = null
    ): mixed {
        if ($value === null) {
            return $default;
        }

        return match ($type) {
            'boolean', 'bool' => filter_var(
                $value,
                FILTER_VALIDATE_BOOLEAN
            ),

            'integer', 'int' => (int) $value,

            'float', 'double' => (float) $value,

            'json', 'array' => static::decodeJson(
                $value,
                $default
            ),

            default => $value,
        };
    }

    protected static function prepareValue(
        mixed $value,
        string $type
    ): ?string {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            'boolean', 'bool' => $value ? '1' : '0',

            'integer', 'int' => (string) ((int) $value),

            'float', 'double' => (string) ((float) $value),

            'json', 'array' => json_encode(
                $value,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ),

            default => (string) $value,
        };
    }

    protected static function decodeJson(
        mixed $value,
        mixed $default = null
    ): mixed {
        if (is_array($value)) {
            return $value;
        }

        $decoded = json_decode(
            $value,
            true
        );

        return json_last_error() === JSON_ERROR_NONE
            ? $decoded
            : $default;
    }
}