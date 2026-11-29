<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Simple key/value store for admin-editable settings. */
class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::find($key)?->value ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /** Addresses that receive a copy of every new website order and enquiry. */
    public static function notifyEmails(): array
    {
        return static::get('notify_emails', []);
    }
}
