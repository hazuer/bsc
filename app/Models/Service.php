<?php

namespace App\Models;

use App\Models\Concerns\HasManagedImages;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'slug', 'icon', 'image', 'summary', 'description', 'items', 'is_featured', 'is_active', 'sort_order'])]
class Service extends Model
{
    use HasManagedImages, HasSlug;

    protected function casts(): array
    {
        return ['items' => 'array', 'is_featured' => 'boolean', 'is_active' => 'boolean'];
    }

    protected function imageColumns(): array
    {
        return ['image'];
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function scopeVisible(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
