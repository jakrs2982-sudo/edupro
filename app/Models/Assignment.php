<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = ['course_id', 'title', 'description', 'due_at', 'max_marks'];

    protected function casts(): array
    {
        return ['due_at' => 'datetime'];
    }

    public function course()      { return $this->belongsTo(Course::class); }
    public function submissions() { return $this->hasMany(AssignmentSubmission::class); }
}
