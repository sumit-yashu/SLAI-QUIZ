<?php

namespace App\Filament\Resources\Questionnaires\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;

class QuestionnairesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('title')->label('Title')->searchable()->sortable(),
                \Filament\Tables\Columns\TextColumn::make('description')->label('Description')->limit(80),
                \Filament\Tables\Columns\TextColumn::make('attempts_count')
                    ->label('Attempts')
                    ->getStateUsing(fn ($record) => $record->attempts()->count()),
                \Filament\Tables\Columns\TextColumn::make('average_score')
                    ->label('Avg Score')
                    ->getStateUsing(fn ($record) => $record->attempts()->avg('score_cached') ? round($record->attempts()->avg('score_cached'), 1) . '%' : '—'),
                \Filament\Tables\Columns\IconColumn::make('is_active')->label('Active')->boolean(),
                \Filament\Tables\Columns\TextColumn::make('created_at')->label('Created')->dateTime(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
