<?php

namespace App\Filament\Resources\JobAlertSubscriberResource\Pages;

use App\Filament\Resources\JobAlertSubscriberResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJobAlertSubscribers extends ListRecords
{
    protected static string $resource = JobAlertSubscriberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
