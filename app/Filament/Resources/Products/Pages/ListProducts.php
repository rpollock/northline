<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Services\ProductCsvImporter;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadCsvTemplate')
                ->label('CSV template')
                ->url(route('admin.products.csv-template'))
                ->icon('heroicon-o-arrow-down-tray'),
            Action::make('importCsv')
                ->label('Import CSV')
                ->icon('heroicon-o-arrow-up-tray')
                ->schema([
                    FileUpload::make('csv')
                        ->label('Product CSV')
                        ->acceptedFileTypes(['text/csv', 'text/plain', 'application/vnd.ms-excel'])
                        ->maxSize(5120)
                        ->storeFiles(false)
                        ->required(),
                ])
                ->modalDescription('Existing products are updated by Shopify variant ID, then slug. Shopify product exports are accepted. Use is_listed=false for checkout-only or hidden products.')
                ->action(function (array $data, ProductCsvImporter $importer): void {
                    $file = $data['csv'] ?? null;
                    if (! $file instanceof TemporaryUploadedFile) {
                        Notification::make()->danger()->title('CSV import failed')->body('Please choose a valid CSV file.')->send();

                        return;
                    }

                    $result = $importer->import($file->getRealPath());
                    $body = "{$result['created']} created, {$result['updated']} updated, {$result['skipped']} skipped.";
                    if ($result['errors'] !== []) {
                        $body .= ' '.implode(' ', array_slice($result['errors'], 0, 5));
                    }

                    Notification::make()
                        ->title('Product import complete')
                        ->body($body)
                        ->success()
                        ->send();
                }),
            CreateAction::make(),
        ];
    }
}
