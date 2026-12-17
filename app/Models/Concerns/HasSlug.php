<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function (self $model): void {
            if (filled($model->slug)) {
                return;
            }

            $base = Str::slug($model->title) ?: 'item';
            $slug = $base;

            for ($i = 2; static::where('slug', $slug)->whereKeyNot($model->getKey())->exists(); $i++) {
                $slug = "{$base}-{$i}";
            }

            $model->slug = $slug;
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
