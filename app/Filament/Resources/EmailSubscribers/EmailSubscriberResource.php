<?php

namespace App\Filament\Resources\EmailSubscribers;

use App\Filament\Resources\EmailSubscribers\Pages\CreateEmailSubscriber;
use App\Filament\Resources\EmailSubscribers\Pages\EditEmailSubscriber;
use App\Filament\Resources\EmailSubscribers\Pages\ListEmailSubscribers;
use App\Filament\Resources\EmailSubscribers\Schemas\EmailSubscriberForm;
use App\Filament\Resources\EmailSubscribers\Tables\EmailSubscribersTable;
use App\Models\EmailSubscriber;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class EmailSubscriberResource extends Resource
{
    protected static ?string $model = EmailSubscriber::class;

    protected static ?string $navigationLabel = 'Subscribers';

    protected static ?string $modelLabel = 'Subscriber';

    protected static ?string $pluralModelLabel = 'Subscribers';

    protected static ?string $recordTitleAttribute = 'email';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static string|UnitEnum|null $navigationGroup = 'Customers';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return EmailSubscriberForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmailSubscribersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEmailSubscribers::route('/'),
            'create' => CreateEmailSubscriber::route('/create'),
            'edit' => EditEmailSubscriber::route('/{record}/edit'),
        ];
    }
}
