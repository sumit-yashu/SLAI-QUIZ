<?php

namespace App\Filament\Resources\Attempts\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ResultsRelationManager extends RelationManager
{
    protected static string $relationship = 'results';

    protected static ?string $recordTitleAttribute = 'id';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('question.text')->label('Question')->wrap()->limit(100),
                Tables\Columns\TextColumn::make('selectedOption.text')->label('Selected')->wrap()->limit(80),
                Tables\Columns\IconColumn::make('is_correct')->label('Correct')->boolean(),
            ])
            ->filters([
                // optional filters
            ])
            ->actions([
                \Filament\Actions\ViewAction::make(),
            ]);
    }
}
