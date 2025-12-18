<?php

namespace App\Filament\Resources\Questionnaires;

use App\Filament\Resources\Questionnaires\Pages\CreateQuestionnaire;
use App\Filament\Resources\Questionnaires\Pages\EditQuestionnaire;
use App\Filament\Resources\Questionnaires\Pages\ListQuestionnaires;
use App\Filament\Resources\Questionnaires\Pages\ViewQuestionnaire;
use App\Filament\Resources\Questionnaires\Schemas\QuestionnaireForm;
use App\Filament\Resources\Questionnaires\Schemas\QuestionnaireInfolist;
use App\Filament\Resources\Questionnaires\Tables\QuestionnairesTable;
use App\Models\Questionnaire;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Schemas\Components\Section;



class QuestionnaireResource extends Resource
{
    protected static ?string $model = Questionnaire::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Section::make('Quiz Details')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Textarea::make('description')
                        ->columnSpanFull(),

                    Forms\Components\Toggle::make('is_active')
                        ->default(true),

                    Forms\Components\TextInput::make('passingScore')
                        ->numeric()
                        ->default(70)
                        ->minValue(0)
                        ->maxValue(100),
                ])
                ->columns(2),

            Section::make('Questions')
                ->schema([
                    Forms\Components\Repeater::make('questions')
                        ->relationship('questions')
                        ->schema([
                            Forms\Components\TextInput::make('text')
                                ->required(),

                            Forms\Components\Repeater::make('answers')
                                ->relationship('answers')
                                ->schema([
                                    Forms\Components\TextInput::make('text')->required(),
                                    Forms\Components\Checkbox::make('is_correct'),
                                ])
                                ->columns(2),
                        ])
                        ->columnSpanFull(),
                ]),
        ]);
    }


    public static function infolist(Schema $schema): Schema
    {
        return QuestionnaireInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return QuestionnairesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\Questionnaires\RelationManagers\AttemptsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListQuestionnaires::route('/'),
            'create' => CreateQuestionnaire::route('/create'),
            'view' => ViewQuestionnaire::route('/{record}'),
            'edit' => EditQuestionnaire::route('/{record}/edit'),
        ];
    }
}
