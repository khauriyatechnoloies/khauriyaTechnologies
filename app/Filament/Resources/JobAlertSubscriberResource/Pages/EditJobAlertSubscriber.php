<?php

namespace App\Filament\Resources\JobAlertSubscriberResource\Pages;

use App\Filament\Resources\JobAlertSubscriberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJobAlertSubscriber extends EditRecord
{
    protected static string $resource = JobAlertSubscriberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
