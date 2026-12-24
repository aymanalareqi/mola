<?php

namespace App\Filament\Resources\ElectronicServiceRequests\Schemas;

use App\Models\ElectronicServiceRequest;
use App\Models\ServiceRequestReply;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class ElectronicServiceRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Electronic service request'))->columnSpanFull()->compact()->columns(['sm' => 2, 'lg' => 4])->schema([
                TextEntry::make('service_title')->label(__('Electronic service'))
                    ->state(fn (ElectronicServiceRequest $record): string => $record->serviceTitle()),
                TextEntry::make('id')->label(__('Request number'))->copyable(),
                TextEntry::make('status')->label(__('Status'))->badge(),
                TextEntry::make('created_at')->label(__('Received at'))->dateTime('j M Y · H:i'),
            ]),
            Group::make()->columnSpan(['lg' => 2])->schema([
                Section::make(__('Request conversation'))->schema([
                    TextEntry::make('subject')->label(__('Subject')),
                    TextEntry::make('message')->label(__('Original request'))->formatStateUsing(self::formatMessage(...)),
                    RepeatableEntry::make('replies')
                        ->hiddenLabel()
                        ->state(fn (ElectronicServiceRequest $record) => $record->replies()->orderBy('id')->get())
                        ->placeholder(__('No replies yet'))
                        ->schema([
                            TextEntry::make('from_staff')->label(__('Sender'))->badge()
                                ->state(fn (ServiceRequestReply $record): string => $record->from_staff ? __('Ministry') : __('Applicant')),
                            TextEntry::make('created_at')->label(__('Sent at'))->dateTime('j M Y · H:i'),
                            TextEntry::make('message')->label(__('Message'))->columnSpanFull()->formatStateUsing(self::formatMessage(...)),
                        ])->columns(['sm' => 2]),
                ]),
                Section::make(__('Submitted fields'))
                    ->visible(fn (ElectronicServiceRequest $record): bool => filled($record->answers))
                    ->schema([ViewEntry::make('answers')->hiddenLabel()->view('filament.services.request-answers')]),
            ]),
            Section::make(__('Applicant information'))->compact()->schema([
                TextEntry::make('full_name')->label(__('Full name')),
                TextEntry::make('email')->label(__('Email address'))->copyable(),
                TextEntry::make('phone')->label(__('Phone number'))->placeholder('—')->copyable(),
                TextEntry::make('updated_at')->label(__('Last updated'))->dateTime('j M Y · H:i'),
            ]),
        ]);
    }

    private static function formatMessage(string $state): HtmlString
    {
        return new HtmlString('<div dir="auto">'.nl2br(e($state), false).'</div>');
    }
}
