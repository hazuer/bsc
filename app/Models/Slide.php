<?php

namespace App\Models;

use App\Models\Concerns\HasManagedImages;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'image', 'is_active', 'sort_order'])]
class Slide extends Model
{
    use HasManagedImages;

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected function imageColumns(): array
    {
        return ['image'];
    }

    public function scopeVisible(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
