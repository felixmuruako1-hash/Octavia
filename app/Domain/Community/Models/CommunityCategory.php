<?php

namespace App\Domain\Community\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommunityCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'icon', 'order'];

    public function posts(): HasMany
    {
        return $this->hasMany(CommunityPost::class, 'category_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
