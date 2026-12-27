<?php

namespace App\Filament\Forms\Components;

use App\Support\MediaContent;
use Filament\Forms\Components\RichEditor;

class AppRichEditor extends RichEditor
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->fileAttachments(false)
            ->linkProtocols(MediaContent::LINK_SCHEMES)
            ->minHeight('15rem')
            ->toolbarButtons([
                ['bold', 'italic', 'underline', 'link'],
                ['h2', 'h3', 'blockquote'],
                ['bulletList', 'orderedList'],
                ['alignStart', 'alignCenter', 'alignEnd', 'alignJustify'],
                ['undo', 'redo'],
            ])
            ->mutateStateForValidationUsing(fn (self $component): ?string => MediaContent::fromEditor($component->getState()))
            ->dehydrateStateUsing(fn (?string $state): ?string => MediaContent::fromEditor($state));
    }

    public function basic(): static
    {
        return $this->minHeight('10rem')->toolbarButtons([
            ['bold', 'italic', 'underline', 'link'],
            ['bulletList', 'orderedList'],
            ['undo', 'redo'],
        ]);
    }

    public function getDefaultStateCasts(): array
    {
        return [new MediaRichEditorStateCast($this)];
    }

    public function getRequiredValidationRule(): string
    {
        // Validate the cleaned content, including documents with only empty paragraphs.
        return $this->isRequired() ? 'required' : 'nullable';
    }
}
