<?php

namespace App\Models\Concerns;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

/**
 * Borra del disco las imágenes que dejan de usarse al editar o eliminar un registro.
 * El modelo debe definir imageColumns().
 */
trait HasManagedImages
{
    /** @return array<int, string> */
    abstract protected function imageColumns(): array;

    protected static function bootHasManagedImages(): void
    {
        static::updated(function (self $model): void {
            foreach ($model->imageColumns() as $column) {
                if ($model->wasChanged($column)) {
                    $old = $model->getPrevious()[$column] ?? null;
                    $old = is_string($old) && str_starts_with($old, '[') ? json_decode($old, true) : $old;
                    self::deleteImages(array_diff(Arr::wrap($old), Arr::wrap($model->{$column})));
                }
            }
        });

        static::deleted(function (self $model): void {
            foreach ($model->imageColumns() as $column) {
                self::deleteImages(Arr::wrap($model->{$column}));
            }
        });
    }

    private static function deleteImages(array $paths): void
    {
        Storage::disk('public')->delete(array_filter($paths));
    }
}
