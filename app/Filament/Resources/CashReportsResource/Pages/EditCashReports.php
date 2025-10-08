<?php

namespace App\Filament\Resources\CashReportsResource\Pages;

use App\Filament\Resources\CashReportsResource\CashReportsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCashReports extends EditRecord
{
    protected static string $resource = CashReportsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
