<?php

namespace App\Filament\Books;

use App\Filament\Books\SalonInventoryRecordResource\Pages;
use App\Models\SalonInventoryRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SalonInventoryRecordResource extends Resource
{
    protected static ?string $model = SalonInventoryRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Salon Inventory';

    protected static ?string $modelLabel = 'Salon Inventory';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('sku_code')->label('SKU')->required()->maxLength(180),
                Forms\Components\TextInput::make('bin_code')->label('Bin')->required()->maxLength(180),
                Forms\Components\TextInput::make('unit_cost')->label('Unit cost')->numeric(),
                Forms\Components\DatePicker::make('expiry_on')->label('Expiry'),
                Forms\Components\TextInput::make('service_price')->label('Price')->numeric(),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sku_code')->label('SKU')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('bin_code')->label('Bin')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('unit_cost')->label('Unit cost')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('expiry_on')->label('Expiry')->date()->sortable(),
                Tables\Columns\TextColumn::make('service_price')->label('Price')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
