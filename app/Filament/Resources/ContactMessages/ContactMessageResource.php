<?php

namespace App\Filament\Resources\ContactMessages;

use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Models\ContactMessage;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static ?string $modelLabel = 'mensaje';

    protected static ?string $pluralModelLabel = 'mensajes';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?int $navigationSort = 4;

    public static function getNavigationBadge(): ?string
    {
        return ((string) ContactMessage::whereNull('read_at')->count()) ?: null;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextEntry::make('name')->label('Nombre'),
            TextEntry::make('created_at')->label('Recibido')->dateTime('d/m/Y H:i'),
            TextEntry::make('email')->label('Correo')->url(fn (ContactMessage $record): string => "mailto:{$record->email}"),
            TextEntry::make('phone')->label('Teléfono')->url(fn (ContactMessage $record): string => 'tel:'.preg_replace('/[^0-9+]/', '', $record->phone)),
            TextEntry::make('service')->label('Servicio')->columnSpanFull(),
            TextEntry::make('message')->label('Mensaje')->formatStateUsing(fn (string $state) => new HtmlString(nl2br(e($state))))->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('read_at')->label('Leído')->boolean()->getStateUsing(fn (ContactMessage $record): bool => $record->read_at !== null),
                TextColumn::make('name')->label('Nombre')->searchable()->weight(fn (ContactMessage $record): ?string => $record->read_at ? null : 'bold'),
                TextColumn::make('email')->label('Correo')->searchable(),
                TextColumn::make('phone')->label('Teléfono'),
                TextColumn::make('service')->label('Servicio')->badge(),
                TextColumn::make('created_at')->label('Recibido')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([TernaryFilter::make('read_at')->label('Leído')->nullable()])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make()->mountUsing(function (ContactMessage $record, ?Schema $schema): void {
                    $record->read_at ?? $record->update(['read_at' => now()]);
                    $schema?->fill($record->attributesToArray());
                }),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageContactMessages::route('/')];
    }
}
