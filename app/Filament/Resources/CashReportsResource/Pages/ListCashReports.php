<?php

namespace App\Filament\Resources\CashReportsResource\Pages;

use App\Filament\Resources\CashReportsResource\CashReportsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCashReports extends ListRecords
{
    protected static string $resource = CashReportsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
