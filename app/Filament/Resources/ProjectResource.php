<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationLabel = 'Projects';

    protected static ?string $navigationGroup = 'Portfolio';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('project_title')
                    ->label('Project Title')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('project_type')
                    ->label('Project Type')
                    ->maxLength(255),

                Forms\Components\TextInput::make('client_name')
                    ->label('Client Name')
                    ->maxLength(255),

                Forms\Components\TextInput::make('role')
                    ->label('Role')
                    ->maxLength(255),

                Forms\Components\DatePicker::make('start_date')
                    ->required(),

                Forms\Components\DatePicker::make('end_date'),

                Forms\Components\Toggle::make('is_current')
                    ->label('Currently Working')
                    ->default(false),

                Forms\Components\Textarea::make('description')
                    ->rows(4),

                Forms\Components\Textarea::make('technologies')
                    ->label('Technologies Used')
                    ->rows(3),

                Forms\Components\TextInput::make('project_url')
                    ->label('Project URL')
                    ->url(),

                Forms\Components\TextInput::make('github_url')
                    ->label('GitHub URL')
                    ->url(),

                Forms\Components\FileUpload::make('thumbnail')
                    ->image()
                    ->directory('projects')
                    ->imagePreviewHeight('150'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),

                Tables\Columns\TextColumn::make('project_title')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('project_type')
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_current')
                    ->boolean()
                    ->label('Current'),

                Tables\Columns\TextColumn::make('start_date')
                    ->date(),

                Tables\Columns\TextColumn::make('end_date')
                    ->date(),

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
            'index' => ProjectResource\Pages\ListProjects::route('/'),
            'create' => ProjectResource\Pages\CreateProject::route('/create'),
            'edit' => ProjectResource\Pages\EditProject::route('/{record}/edit'),
        ];
    }
}