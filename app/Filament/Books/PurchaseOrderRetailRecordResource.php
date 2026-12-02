<?php

namespace App\Filament\Books;

use App\Filament\Books\PurchaseOrderRetailRecordResource\Pages;
use App\Models\PurchaseOrderRetailRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PurchaseOrderRetailRecordResource extends Resource
{
    protected static ?string $model = PurchaseOrderRetailRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Purchase Order Retail';

    protected static ?string $modelLabel = 'Purchase Order Retail';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('po_number')->label('Purchase order number')->required()->maxLength(180),
                Forms\Components\TextInput::make('vendor_name')->label('Vendor')->required()->maxLength(180),
                Forms\Components\DatePicker::make('needed_by')->label('Needed by'),
                Forms\Components\TextInput::make('line_count')->label('Lines')->numeric(),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\DatePicker::make('renewal_on')->label('Renewal'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('po_number')->label('Purchase order number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('vendor_name')->label('Vendor')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('needed_by')->label('Needed by')->date()->sortable(),
                Tables\Columns\TextColumn::make('line_count')->label('Lines')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('renewal_on')->label('Renewal')->date()->sortable(),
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
