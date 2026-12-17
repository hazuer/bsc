<?php

namespace App\Filament\Resources\Services;

use App\Filament\Support\Icons;
use App\Filament\Support\ImageUpload;
use App\Models\Service;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $recordRouteKeyName = 'id';

    protected static ?string $modelLabel = 'servicio';

    protected static ?string $pluralModelLabel = 'servicios';

    protected static ?string $recordTitleAttribute = 'title';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Contenido')->columnSpan(['lg' => 2])->schema([
                TextInput::make('title')->label('Nombre')->required()->maxLength(120),
                Textarea::make('summary')->label('Resumen')->rows(3)->maxLength(400)
                    ->helperText('Se muestra en la tarjeta de inicio y en buscadores.'),
                Repeater::make('items')->label('Lista de trabajos incluidos')
                    ->simple(TextInput::make('item')->required()->maxLength(150))
                    ->defaultItems(0)
                    ->addActionLabel('Agregar trabajo'),
                RichEditor::make('description')->label('Descripción completa')
                    ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3', 'bulletList', 'orderedList'], ['undo', 'redo']]),
            ]),
            Section::make('Publicación')->columnSpan(['lg' => 1])->schema([
                ImageUpload::make('image', 'services')->label('Foto'),
                Select::make('icon')->label('Icono')->options(Icons::options())->default('fa-hammer')->required()->searchable(),
                Toggle::make('is_active')->label('Visible en el sitio')->default(true),
                Toggle::make('is_featured')->label('Mostrar en inicio'),
                TextInput::make('slug')->label('Dirección web')->prefix('/services/')
                    ->alphaDash()->maxLength(150)->unique(ignoreRecord: true)
                    ->helperText('Déjalo vacío para generarla con el nombre.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Foto')->disk('public'),
                TextColumn::make('title')->label('Nombre')->searchable()->sortable(),
                TextColumn::make('projects_count')->label('Proyectos')->counts('projects'),
                ToggleColumn::make('is_featured')->label('En inicio'),
                ToggleColumn::make('is_active')->label('Visible'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->paginated(false)
            ->recordActions([EditAction::make()->iconButton(), DeleteAction::make()->iconButton()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record:id}/edit'),
        ];
    }
}
