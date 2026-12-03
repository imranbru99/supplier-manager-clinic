<?php

namespace App\Filament\Books;

use App\Filament\Books\SupplierManagerClinicSupplyResource\Pages;
use App\Models\SupplierManagerClinicSupply;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SupplierManagerClinicSupplyResource extends Resource
{
    protected static ?string $model = SupplierManagerClinicSupply::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Suppliers · Supplier Manager Clinic';

    protected static ?string $modelLabel = 'Suppliers · Supplier Manager Clinic';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('sku_code')->label('Supplier SKU')->required()->maxLength(180),
                Forms\Components\TextInput::make('last_cost')->label('Last cost')->numeric(),
                Forms\Components\DatePicker::make('next_delivery')->label('Next delivery'),
                Forms\Components\DatePicker::make('contract_until')->label('Contract until'),
                Forms\Components\Textarea::make('supply_note')->label('Supply note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('currency_code')->label('Currency')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sku_code')->label('Supplier SKU')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_cost')->label('Last cost')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_delivery')->label('Next delivery')->date()->sortable(),
                Tables\Columns\TextColumn::make('contract_until')->label('Contract until')->date()->sortable(),
                Tables\Columns\TextColumn::make('supply_note')->label('Supply note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('currency_code')->label('Currency')->searchable()->sortable(),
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
