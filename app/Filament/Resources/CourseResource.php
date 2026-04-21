<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use App\Filament\Resources\CourseResource\RelationManagers\ChaptersRelationManager;
use App\Filament\Resources\CourseResource\RelationManagers\FaqsRelationManager;
use App\Models\Course;
use Filament\Forms\Form;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Illuminate\Support\Str;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static ?string $navigationGroup = 'CMS';
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Courses';

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Basic Information')
                ->schema([

                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(
                            fn($state, $set) =>
                            $set('slug', Str::slug($state))
                        ),

                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->unique(ignoreRecord: true),

                    Forms\Components\Select::make('course_category_id')
                        ->label('Category')
                        ->relationship('category', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Textarea::make('short_description')
                        ->rows(3),

                    Forms\Components\RichEditor::make('long_description')
                        ->columnSpanFull(),

                    Forms\Components\FileUpload::make('thumbnail')
                        ->image()
                        ->directory('courses')
                        ->imagePreviewHeight('150'),

                    Forms\Components\TextInput::make('price')
                        ->numeric()
                        ->prefix('₹')
                        ->required(),

                    Forms\Components\Select::make('level')
                        ->options([
                            'beginner' => 'Beginner',
                            'intermediate' => 'Intermediate',
                            'advanced' => 'Advanced',
                        ])
                        ->required(),

                    Forms\Components\TextInput::make('language'),

                    Forms\Components\DatePicker::make('start_date'),

                    Forms\Components\Toggle::make('certificate'),

                    Forms\Components\TextInput::make('duration')
                        ->placeholder('e.g. 10 hours'),

                    Forms\Components\TextInput::make('tutor_name'),

                    // ✅ Demo Video URL
                    Forms\Components\TextInput::make('demo_video')
                        ->label('Demo Video URL (YouTube)')
                        ->placeholder('https://www.youtube.com/watch?v=VIDEO_ID')
                        ->columnSpanFull()
                        ->url()
                        ->helperText('Paste YouTube link of course demo video'),

                ])->columns(2),

            Forms\Components\Section::make('SEO Meta Details')
                ->schema([

                    Forms\Components\TextInput::make('meta_title'),

                    Forms\Components\Textarea::make('meta_description')
                        ->rows(3),

                    Forms\Components\Textarea::make('meta_keywords')
                        ->rows(2),

                ])
                ->collapsible()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\ImageColumn::make('thumbnail')
                    ->height(50),

                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('price')
                    ->money('INR'), // ₹ symbol and correct formatting

                Tables\Columns\TextColumn::make('level')
                    ->badge(),

                Tables\Columns\TextColumn::make('total_enrollments')
                    ->label('Enrollments'),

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

    public static function getRelations(): array
    {
        return [
            ChaptersRelationManager::class,
            FaqsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
        ];
    }
}
