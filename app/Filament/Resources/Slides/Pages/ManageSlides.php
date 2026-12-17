<?php

namespace App\Filament\Resources\Slides\Pages;

use App\Filament\Resources\Slides\SlideResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageSlides extends ManageRecords
{
    protected static string $resource = SlideResource::class;

    protected static ?string $title = 'Carrusel de inicio';

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
