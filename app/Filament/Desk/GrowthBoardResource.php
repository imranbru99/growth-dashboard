<?php

namespace App\Filament\Desk;

use App\Filament\Desk\GrowthBoardResource\Pages;
use App\Models\GrowthBoard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GrowthBoardResource extends Resource
{
    protected static ?string $model = GrowthBoard::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-trending-up';

    protected static ?string $navigationLabel = 'Growth';

    protected static ?string $modelLabel = 'Growth Dashboard';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('month')->label('Month')->required()->maxLength(180),
                Forms\Components\TextInput::make('gained')->label('Gained')->numeric(),
                Forms\Components\TextInput::make('lost')->label('Lost')->numeric(),
                Forms\Components\Textarea::make('reason')->label('Reason you believe')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('month')->label('Month')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('gained')->label('Gained')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lost')->label('Lost')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reason')->label('Reason you believe')->limit(40)->toggleable(),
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
