<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactResource\Pages;
use App\Models\Contact;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static ?string $navigationIcon = 'heroicon-o-phone';

    protected static ?string $navigationLabel = 'Contacts';

    protected static ?string $navigationGroup = 'Portfolio';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('contact_type')
                    ->label('Contact Type')
                    ->options([
                        'email' => 'Email',
                        'phone' => 'Phone',
                        'whatsapp' => 'WhatsApp',
                        'linkedin' => 'LinkedIn',
                        'github' => 'GitHub',
                        'website' => 'Website',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('contact_value')
                    ->label('Contact Value')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Toggle::make('is_public')
                    ->label('Public')
                    ->default(true),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('contact_type')
                    ->colors([
                        'primary' => 'email',
                        'success' => 'phone',
                        'warning' => 'whatsapp',
                        'info' => 'linkedin',
                        'secondary' => 'github',
                    ]),

                Tables\Columns\TextColumn::make('contact_value')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\IconColumn::make('is_public')
                    ->boolean()
                    ->label('Public'),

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
            'index' => ContactResource\Pages\ListContacts::route('/'),
            'create' => ContactResource\Pages\CreateContact::route('/create'),
            'edit' => ContactResource\Pages\EditContact::route('/{record}/edit'),
        ];
    }
}