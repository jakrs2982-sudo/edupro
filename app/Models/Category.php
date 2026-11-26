<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name_en', 'name_bn'];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    // বর্তমান ভাষা অনুযায়ী নাম
    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'bn'
            ? ($this->name_bn ?: $this->name_en)
            : ($this->name_en ?: (string) $this->name_bn);
    }
}
