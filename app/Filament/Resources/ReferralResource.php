<?php

namespace App\Filament\Resources;

use App\Models\Referral;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Filament\Resources\ReferralResource\Pages;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;

class ReferralResource extends Resource
{
    protected static ?string $model = Referral::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';
    protected static ?string $navigationGroup = 'Sales Management';
    protected static ?string $navigationLabel = 'Referrals';

    /* ================= FORM ================= */

    public static function form(Form $form): Form
    {
        return $form->schema([

            Select::make('referrer_id')
                ->relationship('referrer', 'name')
                ->searchable()
                ->required(),

            Select::make('referred_user_id')
                ->relationship('referredUser', 'name')
                ->searchable()
                ->required(),

            Select::make('course_id')
                ->relationship('course', 'title')
                ->searchable(),

            TextInput::make('purchase_amount')
                ->numeric()
                ->required(),

            TextInput::make('commission_amount')
                ->numeric()
                ->required(),

            TextInput::make('purchased_at')
                ->disabled(),

        ])->columns(2);
    }

    /* ================= TABLE ================= */

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id')->sortable(),

                TextColumn::make('referrer.name')
                    ->label('Referrer')
                    ->searchable(),

                TextColumn::make('referredUser.name')
                    ->label('Referred User')
                    ->searchable(),

                TextColumn::make('course.title')
                    ->label('Course'),

                TextColumn::make('purchase_amount')
                    ->money('INR'),

                TextColumn::make('commission_amount')
                    ->money('INR'),

                BadgeColumn::make('created_at')
                    ->dateTime(),
            ])

            ->actions([

                \Filament\Tables\Actions\ViewAction::make()->slideOver(),

                \Filament\Tables\Actions\EditAction::make(),

                Action::make('Redeem Commission')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {

                        // example: commission_amount 0 kar dena
                        $record->update([
                            'commission_amount' => 0
                        ]);

                        Notification::make()
                            ->success()
                            ->title('Commission Redeemed')
                            ->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReferrals::route('/'),
            'create' => Pages\CreateReferral::route('/create'),
            'edit' => Pages\EditReferral::route('/{record}/edit'),
        ];
    }
}
