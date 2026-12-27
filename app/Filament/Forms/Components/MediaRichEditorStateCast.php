<?php

namespace App\Filament\Forms\Components;

use App\Support\MediaContent;
use Filament\Forms\Components\RichEditor\StateCasts\RichEditorStateCast;

final class MediaRichEditorStateCast extends RichEditorStateCast
{
    public function set(mixed $state): array
    {
        return parent::set(is_string($state) ? MediaContent::html($state) : $state);
    }
}
