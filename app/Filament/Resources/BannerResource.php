<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Home Banners';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make([
                    Forms\Components\TextInput::make('heading1')
                        ->label('Heading 1')
                        ->placeholder('Main banner heading')
                        ->helperText('This will appear as the first line of the banner.')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('heading2')
                        ->label('Heading 2')
                        ->placeholder('Sub heading')
                        ->helperText('This will appear as the second line, smaller text.')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('heading3')
                        ->label('Heading 3')
                        ->placeholder('Highlight text')
                        ->helperText('This text can be highlighted or accentuated.')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('cta1_text')
                        ->label('CTA 1 Text')
                        ->placeholder('Get Started')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('cta1_link')
                        ->label('CTA 1 Link')
                        ->placeholder('https://yourlink.com')
                        ->required()
                        ->url(),
                    Forms\Components\TextInput::make('cta2_text')
                        ->label('CTA 2 Text')
                        ->placeholder('Learn More')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('cta2_link')
                        ->label('CTA 2 Link')
                        ->placeholder('https://yourlink.com')
                        ->required()
                        ->url(),
                    Forms\Components\FileUpload::make('image')
                        ->label('Banner Image')
                        ->image()
                        ->required()
                        ->imagePreviewHeight('200')
                        ->hint('Recommended size: 1920x700 px for best display.')
                        ->helperText('This image will appear as the main banner background.'),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('heading1')->label('Heading 1')->sortable()->searchable()->limit(30),
                Tables\Columns\TextColumn::make('heading2')->label('Heading 2')->sortable()->searchable()->limit(30),
                Tables\Columns\TextColumn::make('heading3')->label('Heading 3')->sortable()->searchable()->limit(30),
                Tables\Columns\BadgeColumn::make('cta1_text')->label('CTA 1')->color('success'),
                Tables\Columns\BadgeColumn::make('cta2_text')->label('CTA 2')->color('primary'),
                Tables\Columns\ImageColumn::make('image')->label('Banner Image')->rounded(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
