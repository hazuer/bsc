<?php

namespace App\Filament\Support;

use Filament\Forms\Components\FileUpload;

/** Campo de imagen común: reduce fotos grandes antes de subirlas y solo acepta formatos web. */
class ImageUpload
{
    public static function make(string $name, string $directory): FileUpload
    {
        return FileUpload::make($name)
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(10240)
            ->automaticallyResizeImagesMode('contain')
            ->automaticallyResizeImagesToWidth('1920')
            ->automaticallyResizeImagesToHeight('1920')
            ->imageResizeUpscale(false)
            ->helperText('JPG, PNG o WebP, hasta 10 MB.');
    }
}
