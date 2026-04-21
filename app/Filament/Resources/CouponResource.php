<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CouponResource\Pages;
use App\Models\Coupon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CouponResource extends Resource
{
    protected static ?string $model = Coupon::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationLabel = 'Coupons';
    protected static ?string $navigationGroup = 'Marketing';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\TextInput::make('code')
                    ->label('Coupon Code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->default(strtoupper(Str::random(8)))
                    ->maxLength(20),

                Forms\Components\Select::make('type')
                    ->label('Discount Type')
                    ->options([
                        'percent' => 'Percentage (%)',
                        'fixed' => 'Fixed Amount (₹)',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('value')
                    ->label('Discount Value')
                    ->numeric()
                    ->required()
                    ->minValue(1),

                Forms\Components\TextInput::make('usage_limit')
                    ->label('Usage Limit')
                    ->numeric()
                    ->nullable()
                    ->minValue(1)
                    ->helperText('Leave empty for unlimited usage'),

                Forms\Components\DatePicker::make('expires_at')
                    ->label('Expiry Date')
                    ->nullable(),

                Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->formatStateUsing(fn($state) => $state === 'percent' ? 'Percentage' : 'Fixed'),

                Tables\Columns\TextColumn::make('value')
                    ->label('Discount')
                    ->sortable(),

                Tables\Columns\TextColumn::make('usage_limit')
                    ->label('Limit'),

                Tables\Columns\TextColumn::make('used_count')
                    ->label('Used'),

                Tables\Columns\TextColumn::make('expires_at')
                    ->date()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                //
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCoupons::route('/'),
            'create' => Pages\CreateCoupon::route('/create'),
            'edit' => Pages\EditCoupon::route('/{record}/edit'),
        ];
    }
}
