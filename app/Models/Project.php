<?php

namespace App\Models;

use App\Models\Concerns\HasManagedImages;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['service_id', 'title', 'slug', 'location', 'summary', 'description', 'cover_image', 'gallery', 'is_featured', 'in_hero', 'is_active', 'sort_order'])]
class Project extends Model
{
    use HasManagedImages, HasSlug;

    protected function casts(): array
    {
        return ['gallery' => 'array', 'is_featured' => 'boolean', 'in_hero' => 'boolean', 'is_active' => 'boolean'];
    }

    protected function imageColumns(): array
    {
        return ['cover_image', 'gallery'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeVisible(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
