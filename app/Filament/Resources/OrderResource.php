<?php

namespace App\Filament\Resources;

use App\Models\Order;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Filament\Resources\OrderResource\Pages;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrdersExport;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Orders';
    protected static ?string $navigationGroup = 'Sales Management';

    /* ===================== FORM ===================== */

    public static function form(Form $form): Form
    {
        return $form->schema([

            // Relations
            Select::make('user_id')
                ->relationship('user', 'name')
                ->searchable()
                ->required(),

            Select::make('course_id')
                ->relationship('course', 'title')
                ->searchable()
                ->required(),

            // Purchased User Details (jo backend me store hai)
            TextInput::make('name')
                ->label('Purchased Name'),

            TextInput::make('email'),

            TextInput::make('mobile'),

            TextInput::make('qualification'),

            TextInput::make('city'),

            TextInput::make('state'),

            // Pricing
            TextInput::make('original_price')
                ->numeric(),

            TextInput::make('final_price')
                ->numeric(),

            // Payment
            TextInput::make('razorpay_order_id')
                ->label('Razorpay Order ID'),

            TextInput::make('payment_id')
                ->label('Payment ID'),

            Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'paid' => 'Paid',
                    'failed' => 'Failed',
                ])
                ->required(),

            Select::make('refund_status')
                ->options([
                    'none' => 'No Refund',
                    'requested' => 'Requested',
                    'refunded' => 'Refunded',
                ])
                ->default('none'),

        ])->columns(2); // clean layout
    }

    /* ===================== TABLE ===================== */

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id')->sortable(),

                TextColumn::make('user.name')
                    ->label('User Account')
                    ->searchable(),

                TextColumn::make('course.title')
                    ->label('Course')
                    ->searchable(),

                TextColumn::make('name')->label('Purchased Name'),
                TextColumn::make('email'),
                TextColumn::make('mobile'),

                TextColumn::make('final_price')
                    ->money('INR')
                    ->sortable(),

                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'paid',
                        'danger' => 'failed',
                    ]),

                BadgeColumn::make('refund_status')
                    ->colors([
                        'gray' => 'none',
                        'warning' => 'requested',
                        'success' => 'refunded',
                    ]),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])

            ->filters([

                SelectFilter::make('status')
                    ->options([
                        'paid' => 'Paid',
                        'pending' => 'Pending',
                        'failed' => 'Failed',
                    ]),

                SelectFilter::make('refund_status')
                    ->options([
                        'none' => 'No Refund',
                        'requested' => 'Requested',
                        'refunded' => 'Refunded',
                    ]),
            ])

            ->actions([

                \Filament\Tables\Actions\ViewAction::make()
                    ->slideOver(),

                \Filament\Tables\Actions\EditAction::make(),

                Action::make('Mark as Paid')
                    ->visible(fn($record) => $record->status !== 'paid')
                    ->action(function ($record) {
                        $record->update(['status' => 'paid']);

                        Notification::make()
                            ->success()
                            ->title('Order marked as Paid')
                            ->send();
                    }),

                Action::make('Refund')
                    ->visible(fn($record) => $record->refund_status !== 'refunded')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update([
                            'refund_status' => 'refunded'
                        ]);

                        Notification::make()
                            ->success()
                            ->title('Order Refunded')
                            ->send();
                    }),
            ])

            ->headerActions([
                Action::make('Export to Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(fn() => Excel::download(new OrdersExport, 'orders.xlsx')),
            ]);
    }

    /* ===================== PAGES ===================== */

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
