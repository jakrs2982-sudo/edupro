<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = ['course_id', 'title', 'video_url', 'content', 'position'];

    public function course() { return $this->belongsTo(Course::class); }

    // YouTube লিংককে embed লিংকে বদলায় (শিক্ষার্থীর পেজে ভিডিও দেখাতে লাগবে)
    public function getEmbedUrlAttribute(): ?string
    {
        $url = $this->video_url;
        if (! $url) {
            return null;
        }
        if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        return $url;
    }
}
