<?php

namespace App\Filament\Resources;

use App\Models\User;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Filament\Resources\UserResource\Pages;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'User Management';
    protected static ?string $navigationLabel = 'Users';

    /* ===================== FORM ===================== */

    public static function form(Form $form): Form
    {
        return $form->schema([

            TextInput::make('name')
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->email()
                ->unique(ignoreRecord: true),

            TextInput::make('phone'),

            TextInput::make('referral_code')
                ->disabled(),

            TextInput::make('city'),

            TextInput::make('state'),

            TextInput::make('college'),

            TextInput::make('education'),

            TextInput::make('passing_year')
                ->numeric(),

            TextInput::make('experience_level'),

            Textarea::make('skills')
                ->columnSpanFull(),

            Textarea::make('bio')
                ->columnSpanFull(),

            FileUpload::make('avatar')
                ->image()
                ->directory('avatars'),

            FileUpload::make('resume')
                ->directory('resumes'),



        ])->columns(2);
    }

    /* ===================== TABLE ===================== */

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id')
                    ->sortable(),

                ImageColumn::make('avatar')
                    ->circular(),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->searchable(),

                TextColumn::make('phone'),

                TextColumn::make('college'),

                TextColumn::make('education'),

                BadgeColumn::make('experience_level')
                    ->colors([
                        'success' => 'advanced',
                        'warning' => 'intermediate',
                        'danger' => 'beginner',
                    ]),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])

            ->filters([
                SelectFilter::make('experience_level')
                    ->options([
                        'beginner' => 'Beginner',
                        'intermediate' => 'Intermediate',
                        'advanced' => 'Advanced',
                    ]),
            ])

            ->actions([
                \Filament\Tables\Actions\ViewAction::make()->slideOver(),
                \Filament\Tables\Actions\EditAction::make(),
            ]);
    }

    /* ===================== PAGES ===================== */

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
