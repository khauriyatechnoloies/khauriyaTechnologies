<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationGroup = 'CMS';
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationLabel = 'Testimonials';

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\FileUpload::make('image')
                ->image()
                ->directory('testimonials')
                ->imagePreviewHeight('120'),

            Forms\Components\TextInput::make('name')
                ->required(),

            Forms\Components\Select::make('course_id')
                ->relationship('course', 'title')
                ->searchable()
                ->required(),

            Forms\Components\Textarea::make('review')
                ->rows(5)
                ->required()
                ->columnSpanFull(),

            Forms\Components\Select::make('rating')
                ->options([
                    1 => '⭐ 1',
                    2 => '⭐⭐ 2',
                    3 => '⭐⭐⭐ 3',
                    4 => '⭐⭐⭐⭐ 4',
                    5 => '⭐⭐⭐⭐⭐ 5',
                ])
                ->required(),

            Forms\Components\Toggle::make('is_active')
                ->default(true),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\ImageColumn::make('image')
                    ->height(40),

                Tables\Columns\TextColumn::make('name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('course.title')
                    ->label('Course')
                    ->sortable(),

                Tables\Columns\TextColumn::make('rating')
                    ->formatStateUsing(fn($state) => str_repeat('⭐', $state)),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
