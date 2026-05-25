<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Eloquent model for the license_settings table.
 * Each row is a key/value pair; use ::get() / ::set() helpers below.
 */
class LicenseSetting extends Model
{
    protected $table = 'license_settings';

    protected $fillable = ['key', 'value'];

    // ------------------------------------------------------------------ //
    // Convenience helpers so callers don't repeat where('key', …) queries //
    // ------------------------------------------------------------------ //

    /** Read a setting value (returns null if missing). */
    public static function get(string $key): ?string
    {
        return static::where('key', $key)->value('value');
    }

    /** Upsert a setting value. */
    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /** Remove a setting row. */
    public static function forget(string $key): void
    {
        static::where('key', $key)->delete();
    }

    /** Return all settings as a plain key → value array. */
    public static function all($columns = ['*']): \Illuminate\Database\Eloquent\Collection
    {
        return parent::all($columns);
    }

    public static function toArray2(): array
    {
        return static::pluck('value', 'key')->toArray();
    }
}
