<?php

namespace App\Domain\Courses\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CourseTag extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_tag_course');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
