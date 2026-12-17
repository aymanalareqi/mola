<?php

namespace App\Filament\Forms\Components;

use enshrined\svgSanitize\Sanitizer;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;

class SvgUpload extends FileUpload
{
    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->visibility('public')
            ->acceptedFileTypes(['image/svg+xml'])
            ->maxSize(256)
            ->saveUploadedFileUsing(static function (FileUpload $component, TemporaryUploadedFile $file): string {
                $sanitizer = new Sanitizer;
                $sanitizer->removeRemoteReferences(true);
                $contents = $file->get();
                $svg = is_string($contents) ? $sanitizer->sanitize($contents) : false;

                if ($svg === false || $svg === '') {
                    throw ValidationException::withMessages([
                        $component->getStatePath() => __('Upload a valid SVG image.'),
                    ]);
                }

                $path = $component->getDirectory().'/'.Str::ulid().'.svg';

                if (! $component->getDisk()->put($path, $svg, $component->getVisibility())) {
                    throw new RuntimeException('Unable to store the SVG image.');
                }

                return $path;
            });
    }
}
