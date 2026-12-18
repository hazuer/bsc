<?php

namespace App\Filament\Resources\Slides\Pages;

use App\Filament\Resources\Slides\SlideResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageSlides extends ManageRecords
{
    protected static string $resource = SlideResource::class;

    protected static ?string $title = 'Fotos de respaldo del hero';

    public function getSubheading(): ?string
    {
        return 'Solo aparecen en el hero si ningún proyecto tiene activado "Mostrar en el hero". Para elegir las fotos del hero, ve a Proyectos.';
    }

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
