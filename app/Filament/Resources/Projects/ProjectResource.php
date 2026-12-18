<?php

namespace App\Filament\Resources\Projects;

use App\Filament\Support\ImageUpload;
use App\Models\Project;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $recordRouteKeyName = 'id';

    protected static ?string $modelLabel = 'proyecto';

    protected static ?string $pluralModelLabel = 'proyectos';

    protected static ?string $recordTitleAttribute = 'title';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Contenido')->columnSpan(['lg' => 2])->schema([
                TextInput::make('title')->label('Nombre')->required()->maxLength(150),
                TextInput::make('location')->label('Ubicación')->placeholder('Yucca Valley, CA')->maxLength(150),
                Textarea::make('summary')->label('Resumen')->rows(2)->maxLength(400)
                    ->helperText('Se usa en buscadores y al compartir el enlace.'),
                RichEditor::make('description')->label('Descripción')
                    ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3', 'bulletList', 'orderedList'], ['undo', 'redo']]),
                ImageUpload::make('gallery', 'projects')->label('Galería de fotos')
                    ->multiple()->reorderable()->appendFiles()->panelLayout('grid')->maxFiles(40)
                    ->helperText('Puedes arrastrar varias fotos a la vez y cambiar su orden.'),
            ]),
            Section::make('Publicación')->columnSpan(['lg' => 1])->schema([
                ImageUpload::make('cover_image', 'projects')->label('Foto de portada'),
                Select::make('service_id')->label('Categoría (servicio)')->relationship('service', 'title')->searchable()->preload(),
                Toggle::make('is_active')->label('Visible en el sitio')->default(true),
                Toggle::make('in_hero')->label('Mostrar en el hero')
                    ->helperText('Fotos grandes al abrir el sitio: hasta 8 proyectos, en el orden de la lista. Necesita foto de portada.'),
                Toggle::make('is_featured')->label('Proyecto destacado')
                    ->helperText('Sección "proyectos destacados" más abajo en el inicio: hasta 6.'),
                TextInput::make('slug')->label('Dirección web')->prefix('/projects/')
                    ->alphaDash()->maxLength(180)->unique(ignoreRecord: true)
                    ->helperText('Déjalo vacío para generarla con el nombre.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_image')->label('Portada')->disk('public'),
                TextColumn::make('title')->label('Nombre')->searchable()->sortable(),
                TextColumn::make('service.title')->label('Categoría')->badge(),
                TextColumn::make('location')->label('Ubicación')->searchable(),
                ToggleColumn::make('in_hero')->label('En hero'),
                ToggleColumn::make('is_featured')->label('Destacado'),
                ToggleColumn::make('is_active')->label('Visible'),
            ])
            ->filters([
                SelectFilter::make('service_id')->label('Categoría')->relationship('service', 'title'),
                TernaryFilter::make('is_active')->label('Visible'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->recordActions([EditAction::make()->iconButton(), DeleteAction::make()->iconButton()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record:id}/edit'),
        ];
    }
}
