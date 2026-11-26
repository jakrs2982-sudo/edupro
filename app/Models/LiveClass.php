<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveClass extends Model
{
    protected $fillable = ['course_id', 'title', 'starts_at', 'duration_minutes', 'room', 'link'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime'];
    }

    public function course() { return $this->belongsTo(Course::class); }

    // যোগ দেওয়ার লিংক: নিজের লিংক থাকলে সেটা, না থাকলে ফ্রি Jitsi রুম
    public function getJoinUrlAttribute(): string
    {
        return $this->link ?: 'https://meet.jit.si/' . $this->room;
    }

    public function getEndsAtAttribute()
    {
        return $this->starts_at->copy()->addMinutes($this->duration_minutes);
    }

    public function getIsLiveAttribute(): bool
    {
        return now()->between($this->starts_at, $this->ends_at);
    }
}
