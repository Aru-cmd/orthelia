<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource\ProductResource;
use App\Models\Product;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ListRecords\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    public function getTabs(): array
    {
        return [

              "All" =>  Tab::make('Semua')
                    ->query(fn (): Builder => Product::query()),
              "Empty Stock" =>  Tab::make('Stok Habis')
                    ->query(fn (): Builder => Product::query()->where('jumlah_stok', 0)),
              "Under Stock" =>  Tab::make('Stok Rendah')
                    ->query(fn (): Builder => Product::query()->where('jumlah_stok', '<', 10))
        ];
    }
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
