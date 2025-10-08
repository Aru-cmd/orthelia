<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class CashFlow extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = "Cash Management";

    protected static string $view = 'filament.pages.cash-flow';
}
