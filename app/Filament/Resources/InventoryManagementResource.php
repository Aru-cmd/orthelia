<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ActionGroup;
use Filament\Support\Enums\FontWeight;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Notifications\Notification;
use Illuminate\Database\Query\Builder;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationLabel = 'Produk';

    protected static ?string $pluralLabel = 'Produk';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Produk')
                    ->schema([
                        Select::make('kategori_id')
                            ->label('Kategori Produk')
                            ->relationship('kategori', 'nama')
                            ->searchable()
                            ->preload(),
                        TextInput::make('nama_produk')
                            ->label('Nama Produk')
                            ->required()
                            ->maxLength(255),
                        FileUpload::make('gambar')
                            ->label('Gambar Stok')
                            ->image()
                            ->directory('products')
                            ->required(),
                        TextInput::make('jumlah_stok')
                            ->label('Jumlah Stok')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        TextInput::make('harga_modal')
                            ->label('Harga Modal')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),
                        TextInput::make('harga_jual')
                            ->label('Harga Jual')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),
                        TextInput::make('no_barcode')
                            ->label('No Barcode')
                            ->maxLength(255),
                        TextInput::make('sku')
                            ->label('SKU')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Toggle::make('produk_aktif')
                            ->label('Produk Aktif')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kategori.nama')
                    ->label('Kategori Produk')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('nama_produk')
                    ->label('Nama Produk')
                    ->weight(FontWeight::Bold)
                    ->sortable()
                    ->searchable(),
                ImageColumn::make('gambar')
                    ->label('Gambar Stok')
                    ->size(50),
                TextColumn::make('jumlah_stok')
                    ->label('Jumlah Stok')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('harga_modal')
                    ->label('Harga Modal')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('harga_jual')
                    ->label('Harga Jual')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('no_barcode')
                    ->label('No Barcode')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('No Barcode disalin!'),
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('SKU disalin!'),
                IconColumn::make('produk_aktif')
                    ->label('Produk Aktif')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada produk')
            ->emptyStateDescription('Buat produk pertama Anda sekarang.')
            ->poll('30s');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}


/**/
/* namespace App\Filament\Resources; */
/**/
/* use App\Filament\Resources\InventoryManagementResource\Pages; */
/* use App\Filament\Resources\InventoryManagementResource\RelationManagers; */
/* use App\Models\InventoryManagement; */
/* use Filament\Forms; */
/* use Filament\Forms\Form; */
/* use Filament\Resources\Resource; */
/* use Filament\Tables; */
/* use Filament\Tables\Table; */
/* use Illuminate\Database\Eloquent\Builder; */
/* use Illuminate\Database\Eloquent\SoftDeletingScope; */
/**/
/* class InventoryManagementResource extends Resource */
/* { */
/*     protected static ?string $model = InventoryManagement::class; */
/**/
/*     protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack'; */
/*     protected static ?string $navigationGroup = "Inventory Management"; */
/**/
/*     public static function form(Form $form): Form */
/*     { */
/*         return $form */
/*             ->schema([ */
/*                 // */
/*             ]); */
/*     } */
/**/
/*     public static function table(Table $table): Table */
/*     { */
/*         return $table */
/*             ->columns([ */
/*                 // */
/*             ]) */
/*             ->filters([ */
/*                 // */
/*             ]) */
/*             ->actions([ */
/*                 Tables\Actions\EditAction::make(), */
/*             ]) */
/*             ->bulkActions([ */
/*                 Tables\Actions\BulkActionGroup::make([ */
/*                     Tables\Actions\DeleteBulkAction::make(), */
/*                 ]), */
/*             ]); */
/*     } */
/**/
/*     public static function getRelations(): array */
/*     { */
/*         return [ */
/*             // */
/*         ]; */
/*     } */
/**/
/*     public static function getPages(): array */
/*     { */
/*         return [ */
/*             'index' => Pages\ListInventoryManagement::route('/'), */
/*             'create' => Pages\CreateInventoryManagement::route('/create'), */
/*             'edit' => Pages\EditInventoryManagement::route('/{record}/edit'), */
/*         ]; */
/*     } */
/* } */
