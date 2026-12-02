<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PrivacyCheckResource\Pages;
use App\Models\PrivacyCheck;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PrivacyCheckResource extends Resource
{
    protected static ?string $model = PrivacyCheck::class;

    protected static ?string $navigationIcon = 'heroicon-o-eye-slash';

    protected static ?string $navigationLabel = 'Privacy';

    protected static ?string $modelLabel = 'Privacy Tools';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('account')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('setting')->label('Setting')->required()->maxLength(180),
                Forms\Components\DatePicker::make('changed_on')->label('Changed'),
                Forms\Components\Toggle::make('tighter')->label('Made tighter'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('setting')->label('Setting')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('changed_on')->label('Changed')->date()->sortable(),
                Tables\Columns\IconColumn::make('tighter')->label('Made tighter')->boolean(),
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
