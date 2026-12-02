<?php

namespace App\Filament\Desk;

use App\Filament\Desk\VerseDayResource\Pages;
use App\Models\VerseDay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VerseDayResource extends Resource
{
    protected static ?string $model = VerseDay::class;

    protected static ?string $navigationIcon = 'heroicon-o-sun';

    protected static ?string $navigationLabel = 'Verses';

    protected static ?string $modelLabel = 'Bible Verse of the Day';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('verse_ref')->label('Verse')->required()->maxLength(180),
                Forms\Components\DatePicker::make('shown_on')->label('Shown on'),
                Forms\Components\Select::make('translation')->label('Translation')->options(['niv' => 'Niv', 'esv' => 'Esv', 'nab' => 'Nab', 'message' => 'Message'])->required(),
                Forms\Components\Toggle::make('carried')->label('Carried past noon'),
                Forms\Components\Select::make('audience')->label('Where it was used')->options(['personal' => 'Personal', 'pulpit' => 'Pulpit', 'class' => 'Class'])->required(),
                Forms\Components\Textarea::make('gloss')->label('Why this verse')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('verse_ref')->label('Verse')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('shown_on')->label('Shown on')->date()->sortable(),
                Tables\Columns\TextColumn::make('translation')->label('Translation')->badge()->searchable(),
                Tables\Columns\IconColumn::make('carried')->label('Carried past noon')->boolean(),
                Tables\Columns\TextColumn::make('audience')->label('Where it was used')->badge()->searchable(),
                Tables\Columns\TextColumn::make('gloss')->label('Why this verse')->limit(40)->toggleable(),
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
