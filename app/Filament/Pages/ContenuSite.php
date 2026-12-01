<?php

namespace App\Filament\Pages;

use App\Models\ParametreCabinet;
use App\Support\CabinetSettings;
use App\Support\HomeContent;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * « Contenu du site » : coordonnées, bannière, sections de l'accueil, témoignages et FAQ,
 * modifiables sans développeur. Tout est enregistré dans parametres_cabinet.
 */
class ContenuSite extends Page
{
    protected static ?string $slug = 'contenu-du-site';

    protected static ?string $title = 'Contenu du site';

    protected static ?string $navigationLabel = 'Contenu du site';

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 0;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    /** Paramètres simples : clé => groupe. */
    private const SETTINGS = [
        'telephone' => 'coordonnees',
        'whatsapp' => 'coordonnees',
        'email_contact' => 'coordonnees',
        'notification_email' => 'notifications',
        'horaires' => 'coordonnees',
        'google_maps_url' => 'coordonnees',
        'linkedin_url' => 'reseaux',
        'facebook_url' => 'reseaux',
        'instagram_url' => 'reseaux',
        'hero_titre' => 'contenu',
    ];

    private const ICONS = [
        'shield-check' => 'Bouclier',
        'scale' => 'Balance',
        'briefcase' => 'Mallette',
        'file-text' => 'Document',
        'calculator' => 'Calculatrice',
        'building' => 'Bâtiment',
        'globe' => 'Globe',
        'calendar' => 'Calendrier',
    ];

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isSuperAdmin();
    }

    public function mount(): void
    {
        $defaults = CabinetSettings::all();
        $map = ParametreCabinet::allMap();

        $data = [];
        foreach (array_keys(self::SETTINGS) as $key) {
            $data[$key] = $map[$key] ?? match ($key) {
                'telephone' => $defaults['phone'],
                'whatsapp' => $defaults['whatsapp'],
                'email_contact', 'notification_email' => $defaults['email'],
                'horaires' => $defaults['hours'],
                'google_maps_url' => $defaults['maps_url'],
                'linkedin_url' => $defaults['linkedin_url'],
                'facebook_url' => $defaults['facebook_url'],
                'instagram_url' => $defaults['instagram_url'],
                'hero_titre' => $defaults['hero_title'],
                default => null,
            };
        }

        foreach (HomeContent::SECTIONS as $section) {
            $data[$section] = HomeContent::get($section) ?? [];
        }

        $data['publish_proof'] = HomeContent::showProof();
        $data['hero_image'] = $map[HomeContent::PREFIX.'hero_image'] ?? null;
        $data['founder_portrait'] = $map[HomeContent::PREFIX.'founder_portrait'] ?? null;

        $this->form->fill($data);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('contenu')
                    ->persistTabInQueryString()
                    ->tabs([
                        Tab::make('Coordonnées')
                            ->icon(Heroicon::OutlinedPhone)
                            ->schema([
                                Section::make('Contact')
                                    ->description('Affichés sur tout le site : en-tête, pied de page, contact, rendez-vous, mentions légales.')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('telephone')->label('Téléphone (affiché)')->required()->maxLength(40),
                                        TextInput::make('whatsapp')->label('Numéro WhatsApp (chiffres, indicatif inclus)')->helperText('Ex. 2290196242024')->required()->maxLength(20),
                                        TextInput::make('email_contact')->label('Email de contact (affiché)')->email()->required(),
                                        TextInput::make('notification_email')->label('Email qui reçoit les demandes')->email()->required(),
                                        Textarea::make('horaires')->label("Horaires d'ouverture")->helperText('Une ligne par période, séparées par « · ». Ex. Lundi – Vendredi : 08h00 – 18h00 · Samedi : 08h00 – 14h00')->rows(2)->required()->columnSpanFull(),
                                        TextInput::make('google_maps_url')->label('Lien Google Maps (itinéraire)')->url()->required()->columnSpanFull(),
                                    ]),
                                Section::make('Réseaux sociaux')
                                    ->columns(3)
                                    ->schema([
                                        TextInput::make('linkedin_url')->label('LinkedIn')->url(),
                                        TextInput::make('facebook_url')->label('Facebook')->url(),
                                        TextInput::make('instagram_url')->label('Instagram')->url(),
                                    ]),
                            ]),

                        Tab::make('Bannière & photos')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                Section::make("Bannière de l'accueil")
                                    ->schema([
                                        TextInput::make('hero_titre')->label('Titre principal (H1)')->required()->maxLength(160),
                                        FileUpload::make('hero_image')
                                            ->label('Photo de la bannière')
                                            ->helperText('Format paysage, 2400 px de large minimum. Elle est automatiquement teintée au bleu IFS. Sans photo : illustration « liasse fiscale ».')
                                            ->image()
                                            ->imageEditor()
                                            ->disk('public')
                                            ->directory('site')
                                            ->maxSize(6144),
                                    ]),
                                Section::make('Portrait du fondateur')
                                    ->schema([
                                        FileUpload::make('founder_portrait')
                                            ->label('Photo portrait')
                                            ->helperText('Format portrait (4:5), 1200 px de large minimum. Sans photo : portrait actuel.')
                                            ->image()
                                            ->imageEditor()
                                            ->disk('public')
                                            ->directory('site')
                                            ->maxSize(4096),
                                    ]),
                            ]),

                        Tab::make('Chiffres clés')
                            ->icon(Heroicon::OutlinedChartBar)
                            ->schema([
                                Section::make('Section « Pourquoi choisir »')
                                    ->schema([
                                        TextInput::make('stats.title')->label('Titre')->required(),
                                        Textarea::make('stats.intro')->label('Chapeau')->rows(2),
                                        Repeater::make('stats.items')
                                            ->label('Cartes')
                                            ->minItems(1)
                                            ->maxItems(3)
                                            ->columns(4)
                                            ->itemLabel(fn (array $state): ?string => trim(($state['value'] ?? '').' '.($state['badge'] ?? '')) ?: null)
                                            ->schema([
                                                Select::make('icon')->label('Icône')->options(self::ICONS)->required(),
                                                TextInput::make('badge')->label('Libellé')->required(),
                                                TextInput::make('value')->label('Chiffre')->required(),
                                                TextInput::make('suffix')->label('Exposant (ex. %)')->maxLength(4),
                                                Textarea::make('text')->label('Description')->rows(2)->columnSpanFull(),
                                            ]),
                                    ]),
                            ]),

                        Tab::make('Méthode')
                            ->icon(Heroicon::OutlinedListBullet)
                            ->schema([
                                Section::make('Comment se déroule votre accompagnement')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('process.eyebrow')->label('Surtitre'),
                                            TextInput::make('process.title')->label('Titre')->required(),
                                        ]),
                                        Repeater::make('process.steps')
                                            ->label('Étapes')
                                            ->minItems(1)
                                            ->maxItems(4)
                                            ->reorderable()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                                            ->schema([
                                                TextInput::make('title')->label('Titre de l\'étape')->required(),
                                                Textarea::make('text')->label('Description')->rows(2)->required(),
                                            ]),
                                    ]),
                            ]),

                        Tab::make('Témoignages & preuves')
                            ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                            ->schema([
                                Section::make('Publication')
                                    ->schema([
                                        Toggle::make('publish_proof')
                                            ->label('Afficher les témoignages, les chiffres de preuve et les références légales sur le site')
                                            ->helperText('À activer uniquement avec de vrais témoignages (accord écrit des clients), de vrais chiffres et vos vrais numéros RCCM / IFU.'),
                                    ]),
                                Section::make('Témoignages clients')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('testimonials.eyebrow')->label('Surtitre'),
                                            TextInput::make('testimonials.title')->label('Titre'),
                                        ]),
                                        Repeater::make('testimonials.items')
                                            ->label('Témoignages')
                                            ->maxItems(4)
                                            ->reorderable()
                                            ->columns(2)
                                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                            ->schema([
                                                Textarea::make('quote')->label('Témoignage')->rows(3)->required()->columnSpanFull(),
                                                TextInput::make('name')->label('Nom ou initiales')->required(),
                                                TextInput::make('role')->label('Fonction & entreprise')->required(),
                                            ]),
                                    ]),
                                Section::make('Chiffres de preuve (section Fondateur)')
                                    ->schema([
                                        Repeater::make('proof')
                                            ->label('Chiffres')
                                            ->maxItems(3)
                                            ->columns(2)
                                            ->schema([
                                                TextInput::make('value')->label('Chiffre (ex. 150+)')->required(),
                                                TextInput::make('label')->label('Libellé')->required(),
                                            ]),
                                    ]),
                                Section::make('Références légales')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('legal.rccm')->label('RCCM'),
                                        TextInput::make('legal.ifu')->label('IFU'),
                                    ]),
                            ]),

                        Tab::make('FAQ')
                            ->icon(Heroicon::OutlinedQuestionMarkCircle)
                            ->schema([
                                Section::make('Questions fréquentes (accueil)')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('faq.eyebrow')->label('Surtitre'),
                                            TextInput::make('faq.title')->label('Titre')->required(),
                                        ]),
                                        Repeater::make('faq.items')
                                            ->label('Questions')
                                            ->reorderable()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['q'] ?? null)
                                            ->schema([
                                                TextInput::make('q')->label('Question')->required(),
                                                Textarea::make('a')->label('Réponse')->rows(3)->required(),
                                            ]),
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
                        Action::make('save')
                            ->label('Enregistrer les modifications')
                            ->submit('save')
                            ->keyBindings(['mod+s']),
                    ])->sticky(),
                ]),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach (self::SETTINGS as $key => $group) {
            $this->put($key, $data[$key] ?? null, $group);
        }

        foreach (HomeContent::SECTIONS as $section) {
            $value = $data[$section] ?? [];
            $value = $this->normalizeLists($value);
            $this->put(HomeContent::PREFIX.$section, json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'accueil');
        }

        $this->put(HomeContent::PREFIX.'publish_proof', ! empty($data['publish_proof']) ? '1' : '0', 'accueil');
        $this->put(HomeContent::PREFIX.'hero_image', $data['hero_image'] ?? null, 'accueil');
        $this->put(HomeContent::PREFIX.'founder_portrait', $data['founder_portrait'] ?? null, 'accueil');

        CabinetSettings::flush();

        Notification::make()
            ->success()
            ->title('Contenu enregistré')
            ->body('Les modifications sont visibles immédiatement sur le site.')
            ->send();
    }

    private function put(string $key, mixed $value, string $group): void
    {
        ParametreCabinet::query()->updateOrCreate(
            ['cle' => $key],
            ['valeur' => is_string($value) ? trim($value) : $value, 'groupe' => $group]
        );
    }

    /** Les répéteurs Filament utilisent des clés UUID : on les remet en listes simples. */
    private function normalizeLists(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        $isList = $value !== [] && collect(array_keys($value))->every(fn ($k) => is_string($k) && preg_match('/^[0-9a-f-]{36}$/', $k));

        $normalized = array_map(fn ($item) => $this->normalizeLists($item), $value);

        return $isList ? array_values($normalized) : $normalized;
    }
}
