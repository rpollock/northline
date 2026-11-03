<?php

namespace App\Filament\Resources\SupplierCredits;

use App\Filament\Resources\SupplierCredits\Pages\EditSupplierCredit;
use App\Filament\Resources\SupplierCredits\Pages\ListSupplierCredits;
use App\Filament\Resources\SupplierCredits\Schemas\SupplierCreditForm;
use App\Filament\Resources\SupplierCredits\Tables\SupplierCreditsTable;
use App\Models\OrderItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class SupplierCreditResource extends Resource
{
    protected static ?string $model = OrderItem::class;

    protected static ?string $modelLabel = 'supplier credit item';

    protected static ?string $pluralModelLabel = 'Supplier credit';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Commerce';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('order')
            ->whereHas('order', function (Builder $query): void {
                $query->whereIn('status', ['paid', 'processing', 'shipped', 'completed']);
            });
    }

    public static function form(Schema $schema): Schema
    {
        return SupplierCreditForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SupplierCreditsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSupplierCredits::route('/'),
            'edit' => EditSupplierCredit::route('/{record}/edit'),
        ];
    }
}
