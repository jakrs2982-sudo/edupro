<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['name', 'value'];

    public static function get(string $name, $default = null)
    {
        return static::where('name', $name)->value('value') ?? $default;
    }

    public static function put(string $name, $value): void
    {
        static::updateOrCreate(['name' => $name], ['value' => $value]);
    }
}
