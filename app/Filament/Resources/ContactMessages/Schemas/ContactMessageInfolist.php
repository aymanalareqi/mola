<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use App\Models\ContactMessage;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class ContactMessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Contact message'))->columnSpan(['lg' => 2])->schema([
                TextEntry::make('subject')->label(__('Subject'))->badge(),
                TextEntry::make('message')->label(__('Message'))
                    ->formatStateUsing(fn (string $state): HtmlString => new HtmlString('<div dir="auto">'.nl2br(e($state), false).'</div>')),
            ]),
            Group::make()->schema([
                Section::make(__('Status'))->compact()->schema([
                    TextEntry::make('review_status')->label(__('Status'))->hiddenLabel()->badge()
                        ->state(fn (ContactMessage $record): string => $record->handled_at === null ? 'pending' : 'reviewed')
                        ->formatStateUsing(fn (string $state): string => __($state === 'reviewed' ? 'Reviewed' : 'Awaiting review'))
                        ->color(fn (string $state): string => $state === 'reviewed' ? 'success' : 'warning'),
                    TextEntry::make('created_at')->label(__('Received at'))->dateTime('j M Y · H:i'),
                    TextEntry::make('handled_at')->label(__('Reviewed at'))->dateTime('j M Y · H:i')
                        ->visible(fn (ContactMessage $record): bool => $record->handled_at !== null),
                ]),
                Section::make(__('Sender'))->compact()->schema([
                    TextEntry::make('full_name')->label(__('Full name')),
                    TextEntry::make('email')->label(__('Email address'))->copyable(),
                    TextEntry::make('phone')->label(__('Phone number'))->placeholder('—')->copyable(),
                ]),
            ]),
        ]);
    }
}
