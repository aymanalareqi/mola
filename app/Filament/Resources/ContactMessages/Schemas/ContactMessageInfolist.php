<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class ContactMessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Contact message'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('full_name')->label(__('Full name')),
                TextEntry::make('email')->label(__('Email address')),
                TextEntry::make('phone')->label(__('Phone number'))->placeholder('—'),
                TextEntry::make('subject')->label(__('Subject'))->badge(),
                TextEntry::make('message')->label(__('Message'))->columnSpanFull()
                    ->formatStateUsing(fn (string $state): HtmlString => new HtmlString('<div dir="auto">'.nl2br(e($state), false).'</div>')),
            ]),
            Section::make(__('Status'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('created_at')->label(__('Received at'))->dateTime(),
                TextEntry::make('handled_at')->label(__('Reviewed at'))->dateTime()->placeholder(__('Awaiting review')),
            ]),
        ]);
    }
}
