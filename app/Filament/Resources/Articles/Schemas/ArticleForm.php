<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Enums\ArticleStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Contenu éditorial')
                    ->columns(2)
                    ->schema([
                        TextInput::make('titre')
                            ->label('Titre de l\'article')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set, $record) => $record === null ? $set('slug', Str::slug((string) $state)) : null),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Select::make('categorie')
                            ->label('Catégorie')
                            ->options([
                                'Conformité DGI' => 'Conformité DGI',
                                'Fiscalité PME' => 'Fiscalité PME',
                                'Droit des affaires' => 'Droit des affaires',
                                'Diaspora & Investissement' => 'Diaspora & Investissement',
                            ])
                            ->required(),
                        Select::make('statut')
                            ->label('Statut')
                            ->options(collect(ArticleStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                            ->default(ArticleStatus::Brouillon->value)
                            ->required(),
                        DateTimePicker::make('published_at')->label('Date de publication'),
                        Select::make('auteur_id')
                            ->label('Auteur')
                            ->relationship('auteur', 'name')
                            ->default(fn () => auth()->id()),
                        Textarea::make('extrait')->label('Extrait')->rows(2)->required()->columnSpanFull(),
                        Textarea::make('contenu')->label('Contenu de l\'article')->rows(10)->required()->columnSpanFull(),
                        FileUpload::make('image_couverture')
                            ->label('Visuel de couverture (optionnel)')
                            ->image()
                            ->disk('public')
                            ->directory('articles')
                            ->maxSize(2048)
                            ->columnSpanFull(),
                    ]),
                Section::make('Référencement SEO')
                    ->columns(2)
                    ->schema([
                        TextInput::make('meta_title')->label('Meta title')->maxLength(255),
                        Textarea::make('meta_description')->label('Meta description')->rows(2)->maxLength(320),
                    ]),
            ]);
    }
}
