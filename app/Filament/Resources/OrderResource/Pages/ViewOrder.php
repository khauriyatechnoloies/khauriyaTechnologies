<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([

                Section::make('User Details')
                    ->schema([
                        TextEntry::make('user.name')->label('User Account'),
                        TextEntry::make('name')->label('Purchased Name'),
                        TextEntry::make('email'),
                        TextEntry::make('mobile'),
                        TextEntry::make('qualification'),
                        TextEntry::make('city'),
                        TextEntry::make('state'),
                    ]),

                Section::make('Course Details')
                    ->schema([
                        TextEntry::make('course.title'),
                    ]),

                Section::make('Payment Details')
                    ->schema([
                        TextEntry::make('original_price'),
                        TextEntry::make('final_price'),
                        TextEntry::make('razorpay_order_id'),
                        TextEntry::make('payment_id'),
                        TextEntry::make('status'),
                        TextEntry::make('refund_status'),
                        TextEntry::make('created_at')->dateTime(),
                    ]),
            ]);
    }
}
