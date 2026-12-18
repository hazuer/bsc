<?php

namespace App\Filament\Pages;

use App\Filament\Support\ImageUpload;
use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

/** @property-read Schema $form */
class ManageSettings extends Page
{
    private const IMAGES = ['logo', 'about_image'];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Textos y datos del sitio';

    protected static ?string $title = 'Textos y datos del sitio';

    protected static ?string $slug = 'settings';

    protected static ?int $navigationSort = 5;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Setting::values());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Tabs::make()->persistTabInQueryString()->tabs([
                Tab::make('Empresa')->columns(2)->schema([
                    TextInput::make('company_name')->label('Nombre comercial')->required()->maxLength(120),
                    TextInput::make('legal_name')->label('Razón social')->maxLength(150)->helperText('Aparece en el pie de página.'),
                    ImageUpload::make('logo', 'settings')->label('Logo')->helperText('Déjalo vacío para usar el logo BSC incluido. Conviene un PNG con fondo transparente.'),
                    Textarea::make('footer_text')->label('Texto del pie de página')->rows(4)->maxLength(400),
                    Textarea::make('meta_description')->label('Descripción para buscadores')->rows(2)->maxLength(200)->columnSpanFull(),
                ]),
                Tab::make('Contacto')->columns(2)->schema([
                    TextInput::make('phone')->label('Teléfono')->tel()->maxLength(40),
                    TextInput::make('email')->label('Correo público')->email()->maxLength(180),
                    TextInput::make('notification_email')->label('Correo que recibe los mensajes')->email()->maxLength(180)
                        ->helperText('Si está vacío, se usa el correo público.'),
                    TextInput::make('business_hours')->label('Horario')->maxLength(150),
                    TextInput::make('address')->label('Dirección')->maxLength(250)->columnSpanFull()->helperText('Vacía = no se muestra.'),
                    TextInput::make('map_embed_url')->label('Mapa de Google')->columnSpanFull()
                        ->helperText('En Google Maps: Compartir > Insertar un mapa. Pega aquí el código o su enlace. Vacío = no se muestra.')
                        ->dehydrateStateUsing(fn (?string $state): ?string => self::mapUrl($state))
                        ->rule(fn () => function (string $attribute, mixed $value, \Closure $fail): void {
                            if (filled($value) && self::mapUrl($value) === null) {
                                $fail('Debe ser un mapa insertable de Google Maps.');
                            }
                        }),
                    TextInput::make('facebook_url')->label('Facebook')->url()->startsWith(['https://'])->maxLength(250),
                    TextInput::make('instagram_url')->label('Instagram')->url()->startsWith(['https://'])->maxLength(250),
                ]),
                Tab::make('Inicio')->columns(2)->schema([
                    TextInput::make('hero_title')->label('Título principal')->required()->maxLength(120),
                    TextInput::make('hero_highlight')->label('Título destacado')->maxLength(120),
                    Textarea::make('hero_description')->label('Descripción principal')->rows(3)->maxLength(400)->columnSpanFull(),
                    TextInput::make('hero_button_quote')->label('Botón de cotización')->placeholder('Request a Quote')->maxLength(40)
                        ->helperText('Lleva al formulario de contacto. Vacío = texto de ejemplo.'),
                    TextInput::make('hero_button_work')->label('Botón de proyectos')->placeholder('See Our Work')->maxLength(40)
                        ->helperText('Lleva al portafolio. Vacío = texto de ejemplo.'),
                    TextInput::make('services_title')->label('Título de servicios')->maxLength(150),
                    Textarea::make('services_description')->label('Texto de servicios')->rows(2)->maxLength(400),
                    TextInput::make('projects_title')->label('Título de proyectos')->maxLength(150),
                    Textarea::make('projects_description')->label('Texto de proyectos')->rows(2)->maxLength(400),
                    TextInput::make('contact_title')->label('Título de contacto')->maxLength(150),
                    Textarea::make('contact_description')->label('Texto de contacto')->rows(2)->maxLength(400),
                ]),
                Tab::make('Nosotros')->columns(2)->schema([
                    TextInput::make('about_title')->label('Título')->maxLength(150),
                    TextInput::make('years_experience')->label('Años de experiencia')->maxLength(10)->placeholder('15+'),
                    RichEditor::make('about_text')->label('Texto')->columnSpanFull()
                        ->toolbarButtons([['bold', 'italic', 'link'], ['bulletList', 'orderedList'], ['undo', 'redo']]),
                    ImageUpload::make('about_image', 'settings')->label('Foto'),
                    Textarea::make('about_mission')->label('Misión')->rows(4)->maxLength(500),
                    Repeater::make('about_features')->label('Puntos destacados')->columnSpanFull()->columns(2)->maxItems(4)
                        ->addActionLabel('Agregar punto')
                        ->schema([
                            TextInput::make('title')->label('Título')->required()->maxLength(80),
                            TextInput::make('text')->label('Texto')->required()->maxLength(200),
                        ]),
                ]),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Guardar cambios')->submit('save')->keyBindings(['mod+s']),
                    ])->key('form-actions'),
                ]),
        ]);
    }

    public function save(): void
    {
        $previous = Setting::values();
        $data = $this->form->getState();

        Setting::put($data);

        foreach (self::IMAGES as $key) {
            $old = $previous[$key] ?? null;

            if (filled($old) && $old !== ($data[$key] ?? null)) {
                Storage::disk('public')->delete($old);
            }
        }

        Notification::make()->success()->title('Cambios guardados')->send();
    }

    /** Acepta el enlace o el código <iframe> completo; solo permite mapas de Google. */
    private static function mapUrl(?string $value): ?string
    {
        if (preg_match('/src="([^"]+)"/', (string) $value, $match)) {
            $value = html_entity_decode($match[1]);
        }

        return preg_match('#^https://(www|maps)\.google\.com/maps(/embed)?\?\S+$#', trim((string) $value)) ? trim($value) : null;
    }
}
