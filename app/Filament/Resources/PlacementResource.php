<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlacementResource\Pages;
use App\Models\Placement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\BadgeColumn;

class PlacementResource extends Resource
{
    protected static ?string $model = Placement::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Placements';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Student Details')
                    ->schema([

                        Forms\Components\FileUpload::make('student_image')
                            ->image()
                            ->directory('placements/students')
                            ->imagePreviewHeight('150'),

                        Forms\Components\TextInput::make('student_name')
                            ->required(),

                        Forms\Components\TextInput::make('placed_at')
                            ->label('Placed At (Company)')
                            ->required(),

                        Forms\Components\TextInput::make('higher_education'),

                        Forms\Components\TextInput::make('stream'),

                        Forms\Components\TextInput::make('passout_year')
                            ->numeric(),

                        Forms\Components\TextInput::make('percentage'),

                    ])->columns(2),

                Forms\Components\Section::make('Social Media Links')
                    ->schema([

                        Forms\Components\TextInput::make('facebook_url')
                            ->url(),

                        Forms\Components\TextInput::make('instagram_url')
                            ->url(),

                        Forms\Components\TextInput::make('youtube_url')
                            ->url(),

                        Forms\Components\TextInput::make('linkedin_url')
                            ->url(),

                        Forms\Components\TextInput::make('x_url')
                            ->label('X (Twitter) URL')
                            ->url(),

                    ])->columns(2),

                Forms\Components\Section::make('Testimonial')
                    ->schema([

                        Forms\Components\FileUpload::make('testimonial_image')
                            ->label('Handwritten Review Image')
                            ->image()
                            ->directory('placements/testimonials')
                            ->imagePreviewHeight('200'),

                    ]),

                Forms\Components\Toggle::make('is_featured')
                    ->label('Featured Placement'),

                Forms\Components\Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ])
                    ->default('active')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('student_image')
                    ->label('Photo')
                    ->square(),

                TextColumn::make('student_name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('placed_at')
                    ->label('Company')
                    ->searchable(),

                TextColumn::make('stream'),

                TextColumn::make('passout_year'),

                BadgeColumn::make('status')
                    ->colors([
                        'success' => 'active',
                        'danger' => 'inactive',
                    ]),


                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPlacements::route('/'),
            'create' => Pages\CreatePlacement::route('/create'),
            'edit' => Pages\EditPlacement::route('/{record}/edit'),
        ];
    }
}
