<?php

namespace App\Filament\Desk;

use App\Filament\Desk\StudyNoteResource\Pages;
use App\Models\StudyNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StudyNoteResource extends Resource
{
    protected static ?string $model = StudyNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Study';

    protected static ?string $modelLabel = 'Study Notes';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('subject')->label('Subject')->required()->maxLength(180),
                Forms\Components\TextInput::make('source_page')->label('Source page')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('can_teach')->label('Can explain aloud'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('subject')->label('Subject')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source_page')->label('Source page')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('can_teach')->label('Can explain aloud')->boolean(),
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
