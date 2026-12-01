<?php

namespace App\Filament\Resources\MessageContacts;

use App\Filament\Resources\MessageContacts\Pages\EditMessageContact;
use App\Filament\Resources\MessageContacts\Pages\ListMessageContacts;
use App\Filament\Resources\MessageContacts\Pages\ViewMessageContact;
use App\Filament\Resources\MessageContacts\Schemas\MessageContactForm;
use App\Filament\Resources\MessageContacts\Schemas\MessageContactInfolist;
use App\Filament\Resources\MessageContacts\Tables\MessageContactsTable;
use App\Models\MessageContact;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MessageContactResource extends Resource
{
    protected static ?string $model = MessageContact::class;

    protected static ?string $slug = 'messages';

    protected static ?string $modelLabel = 'Message de contact';

    protected static ?string $pluralModelLabel = 'Messages de contact';

    protected static ?string $navigationLabel = 'Messages de contact';

    protected static string|UnitEnum|null $navigationGroup = 'Acquisition & Leads';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?string $recordTitleAttribute = 'objet';

    public static function getNavigationBadge(): ?string
    {
        $unread = MessageContact::query()->nonLu()->count();

        return $unread > 0 ? (string) $unread : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return MessageContactForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MessageContactInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MessageContactsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMessageContacts::route('/'),
            'view' => ViewMessageContact::route('/{record}'),
            'edit' => EditMessageContact::route('/{record}/edit'),
        ];
    }
}
