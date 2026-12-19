<?php

namespace App\Filament\Resources\ElectronicServiceRequests\Pages;

use App\Enums\ServiceRequestStatus;
use App\Filament\Resources\ElectronicServiceRequests\ElectronicServiceRequestResource;
use App\Models\ElectronicServiceRequest;
use App\Support\ServiceRequestAccess;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Validation\Rule;

class ViewElectronicServiceRequest extends ViewRecord
{
    protected static string $resource = ElectronicServiceRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('reply')
                ->label(__('Reply to request'))
                ->authorize('update')
                ->schema([
                    Textarea::make('message')->label(__('Reply'))->required()->maxLength(5000)->trim()->rows(5),
                ])
                ->action(function (ElectronicServiceRequest $record, array $data, Action $action): void {
                    $record->replies()->create([
                        'message' => $data['message'],
                        'from_staff' => true,
                        'admin_id' => Filament::auth()->id(),
                    ]);
                    $record->unsetRelation('replies');

                    if (ServiceRequestAccess::send($record, newReply: true)) {
                        $action->success();
                    } else {
                        Notification::make()->warning()->title(__('Reply saved but email could not be sent'))->send();
                    }
                })
                ->successNotificationTitle(__('Reply sent')),
            Action::make('changeStatus')
                ->label(__('Update request status'))
                ->authorize('update')
                ->fillForm(fn (ElectronicServiceRequest $record): array => ['status' => $record->status->value])
                ->schema([
                    Select::make('status')->label(__('Status'))->options(ServiceRequestStatus::class)
                        ->rule(Rule::enum(ServiceRequestStatus::class))->required(),
                ])
                ->action(function (ElectronicServiceRequest $record, array $data, Action $action): void {
                    $record->status = $data['status'];
                    $record->save();
                    $action->success();
                })
                ->successNotificationTitle(__('Request status updated')),
        ];
    }
}
