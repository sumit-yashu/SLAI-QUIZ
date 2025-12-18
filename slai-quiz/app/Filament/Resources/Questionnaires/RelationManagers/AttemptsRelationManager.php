<?php

namespace App\Filament\Resources\Questionnaires\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class AttemptsRelationManager extends RelationManager
{
    protected static string $relationship = 'attempts';

    protected static ?string $recordTitleAttribute = 'name';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Participant')->sortable(),
                Tables\Columns\TextColumn::make('score_cached')->label('Score')->formatStateUsing(fn($state) => $state !== null ? round($state, 1) . '%' : '—'),
                Tables\Columns\IconColumn::make('passed')->label('Passed')->boolean(),
                Tables\Columns\TextColumn::make('submitted_at')->label('Submitted')->dateTime(),
            ])
            ->filters([
                // add filters if needed
            ])
            ->headerActions([
                // disallow creating attempts from the relation manager UI by default
            ])
            ->actions([
                \Filament\Actions\ViewAction::make(),
            ]);
    }
}
