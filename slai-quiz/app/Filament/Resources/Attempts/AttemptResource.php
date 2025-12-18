<?php

namespace App\Filament\Resources\Attempts;

use App\Filament\Resources\Attempts\Pages;
use App\Filament\Resources\Attempts\RelationManagers\ResultsRelationManager;
use App\Models\Attempt;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Support\Icons\Heroicon;


class AttemptResource extends Resource
{
    protected static ?string $model = Attempt::class;

    protected static BackedEnum|string|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static UnitEnum|string|null $navigationGroup = 'Questionnaires';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Participant')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('questionnaire.title')->label('Questionnaire')->sortable(),
                Tables\Columns\TextColumn::make('started_at')->label('Started')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('submitted_at')->label('Submitted')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('score_cached')->label('Score')->formatStateUsing(fn($state) => $state !== null ? round($state, 1) . '%' : '—')->sortable(),
                Tables\Columns\IconColumn::make('passed')->label('Passed')->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('passed')->label('Passed'),
            ])
            ->actions([
                \Filament\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ResultsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAttempts::route('/'),
            'view' => Pages\ViewAttempt::route('/{record}'),
        ];
    }
}
