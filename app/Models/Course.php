<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'category_id', 'teacher_id', 'title_en', 'title_bn',
        'description', 'price', 'level', 'status',
    ];

    public function category()    { return $this->belongsTo(Category::class); }
    public function teacher()     { return $this->belongsTo(User::class, 'teacher_id'); }
    public function lessons()     { return $this->hasMany(Lesson::class)->orderBy('position'); }
    public function liveClasses() { return $this->hasMany(LiveClass::class); }
    public function assignments() { return $this->hasMany(Assignment::class); }
    public function quizzes()     { return $this->hasMany(Quiz::class); }

    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments')->withTimestamps();
    }

    // শুধু প্রকাশিত কোর্স
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'bn'
            ? ($this->title_bn ?: $this->title_en)
            : ($this->title_en ?: (string) $this->title_bn);
    }

    // এই শিক্ষার্থীর অগ্রগতি (০ থেকে ১০০)
    public function progressFor(User $user): int
    {
        $ids = $this->lessons()->pluck('id');
        if ($ids->isEmpty()) {
            return 0;
        }
        $done = LessonProgress::where('user_id', $user->id)->whereIn('lesson_id', $ids)->count();

        return (int) round($done / $ids->count() * 100);
    }
}
