<?php

namespace App\Filament\Resources\ConsultationRequests\Schemas;

use App\Models\ConsultationReply;
use App\Models\ConsultationRequest;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class ConsultationRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Electronic service request'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('service_title')->label(__('Electronic service'))
                    ->state(fn (ConsultationRequest $record): string => $record->serviceTitle()),
                TextEntry::make('full_name')->label(__('Full name')),
                TextEntry::make('email')->label(__('Email address')),
                TextEntry::make('phone')->label(__('Phone number'))->placeholder('—'),
                TextEntry::make('subject')->label(__('Subject')),
                TextEntry::make('id')->label(__('Request number')),
                TextEntry::make('message')->label(__('Message'))->columnSpanFull()
                    ->formatStateUsing(fn (string $state): HtmlString => new HtmlString('<div dir="auto">'.nl2br(e($state), false).'</div>')),
            ]),
            Section::make(__('Submitted fields'))->columnSpanFull()
                ->visible(fn (ConsultationRequest $record): bool => filled($record->answers))
                ->schema([ViewEntry::make('answers')->hiddenLabel()->view('filament.services.request-answers')]),
            Section::make(__('Status'))->columnSpanFull()->columns(3)->schema([
                TextEntry::make('status')->label(__('Status'))->badge(),
                TextEntry::make('created_at')->label(__('Received at'))->dateTime(),
                TextEntry::make('updated_at')->label(__('Last updated'))->dateTime(),
            ]),
            Section::make(__('Request conversation'))->columnSpanFull()->schema([
                RepeatableEntry::make('replies')
                    ->hiddenLabel()
                    ->state(fn (ConsultationRequest $record) => $record->replies()->orderBy('id')->get())
                    ->placeholder(__('No replies yet'))
                    ->schema([
                        TextEntry::make('from_staff')->label(__('Sender'))
                            ->state(fn (ConsultationReply $record): string => $record->from_staff ? __('Ministry') : __('Applicant')),
                        TextEntry::make('created_at')->label(__('Sent at'))->dateTime(),
                        TextEntry::make('message')->label(__('Message'))->columnSpanFull()
                            ->formatStateUsing(fn (string $state): HtmlString => new HtmlString('<div dir="auto">'.nl2br(e($state), false).'</div>')),
                    ])->columns(2),
            ]),
        ]);
    }
}
