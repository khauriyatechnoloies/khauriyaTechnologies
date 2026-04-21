<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JobAlertSubscriberResource\Pages;
use App\Models\JobAlertSubscriber;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\DeleteAction;

class JobAlertSubscriberResource extends Resource
{
    protected static ?string $model = JobAlertSubscriber::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationGroup = 'Jobs Management';
    protected static ?string $label = 'Job Subscribers';

    // FORM (optional - mostly not needed)
    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('email')
                ->email()
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),
        ]);
    }

    // TABLE
    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable(),

                TextColumn::make('email')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-o-at-symbol'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Subscribed At'),
            ])
            ->filters([
                //
            ])
            ->actions([
                DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJobAlertSubscribers::route('/'),
            'create' => Pages\CreateJobAlertSubscriber::route('/create'),
            'edit' => Pages\EditJobAlertSubscriber::route('/{record}/edit'),
        ];
    }
}
