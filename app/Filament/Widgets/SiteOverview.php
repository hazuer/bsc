<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\Services\ServiceResource;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiteOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Mensajes sin leer', ContactMessage::whereNull('read_at')->count())->url(ContactMessageResource::getUrl()),
            Stat::make('Proyectos visibles', Project::where('is_active', true)->count())
                ->description(Project::where('is_active', false)->count().' ocultos')->url(ProjectResource::getUrl()),
            Stat::make('Servicios visibles', Service::where('is_active', true)->count())->url(ServiceResource::getUrl()),
        ];
    }
}
