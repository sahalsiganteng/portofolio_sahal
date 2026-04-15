<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SkillResource\Pages;
use App\Models\Skill;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SkillResource extends Resource
{
    protected static ?string $model = Skill::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Skills';

    protected static ?string $navigationGroup = 'Portfolio';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('skill_name')
                    ->label('Skill Name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('proficiency_level')
                    ->label('Proficiency Level')
                    ->options([
                        'beginner' => 'Beginner',
                        'intermediate' => 'Intermediate',
                        'advanced' => 'Advanced',
                        'expert' => 'Expert',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('category')
                    ->label('Category')
                    ->maxLength(255)
                    ->placeholder('e.g. Frontend, Backend, DevOps'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),

                Tables\Columns\TextColumn::make('skill_name')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('proficiency_level')
                    ->colors([
                        'secondary' => 'beginner',
                        'info' => 'intermediate',
                        'warning' => 'advanced',
                        'success' => 'expert',
                    ]),

                Tables\Columns\TextColumn::make('category')
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => SkillResource\Pages\ListSkills::route('/'),
            'create' => SkillResource\Pages\CreateSkill::route('/create'),
            'edit' => SkillResource\Pages\EditSkill::route('/{record}/edit'),
        ];
    }
}