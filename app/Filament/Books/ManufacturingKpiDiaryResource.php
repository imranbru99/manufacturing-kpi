<?php

namespace App\Filament\Books;

use App\Filament\Books\ManufacturingKpiDiaryResource\Pages;
use App\Models\ManufacturingKpiDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ManufacturingKpiDiaryResource extends Resource
{
    protected static ?string $model = ManufacturingKpiDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Quarryhouse';

    protected static ?string $modelLabel = 'Diary · Quarryhouse';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\DatePicker::make('follow_up_on')->label('Follow up'),
                Forms\Components\Textarea::make('entry_body')->label('What happened')->rows(4)->columnSpanFull(),
                Forms\Components\Select::make('severity')->label('Severity')->options(['info' => 'Info', 'watch' => 'Watch', 'act' => 'Act', 'stop' => 'Stop'])->required(),
                Forms\Components\TextInput::make('witness_name')->label('Witness')->required()->maxLength(180),
                Forms\Components\DatePicker::make('happened_on')->label('Happened'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('follow_up_on')->label('Follow up')->date()->sortable(),
                Tables\Columns\TextColumn::make('entry_body')->label('What happened')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('severity')->label('Severity')->badge()->searchable(),
                Tables\Columns\TextColumn::make('witness_name')->label('Witness')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('happened_on')->label('Happened')->date()->sortable(),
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
