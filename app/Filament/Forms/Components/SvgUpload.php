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
    private const array RASTER_EXTENSIONS = [
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/jpeg' => 'jpg',
    ];

    protected bool $acceptsRasterImages = false;

    public function allowRasterImages(): static
    {
        $this->acceptsRasterImages = true;

        return $this;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->visibility('public')
            ->acceptedFileTypes(fn (): array => $this->acceptsRasterImages
                ? ['image/svg+xml', ...array_keys(self::RASTER_EXTENSIONS)]
                : ['image/svg+xml'])
            ->maxSize(fn (): int => $this->acceptsRasterImages ? 2048 : 256)
            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => $this->storeImage($file));
    }

    private function storeImage(TemporaryUploadedFile $file): string
    {
        $mimeType = $file->getMimeType();
        $contents = $file->get();

        if ($mimeType === 'image/svg+xml') {
            $sanitizer = new Sanitizer;
            $sanitizer->removeRemoteReferences(true);
            $contents = is_string($contents) ? $sanitizer->sanitize($contents) : false;
            $extension = 'svg';
        } else {
            $extension = $this->acceptsRasterImages ? (self::RASTER_EXTENSIONS[$mimeType] ?? null) : null;
            $image = is_string($contents) ? getimagesizefromstring($contents) : false;
            if ($extension === null || $image === false || $image['mime'] !== $mimeType) {
                throw ValidationException::withMessages([
                    $this->getStatePath() => __('Upload a valid PNG, WebP, or JPEG image.'),
                ]);
            }
        }

        if ($contents === false || $contents === '') {
            throw ValidationException::withMessages([
                $this->getStatePath() => __('Upload a valid SVG image.'),
            ]);
        }

        $path = $this->getDirectory().'/'.Str::ulid().'.'.$extension;

        if (! $this->getDisk()->put($path, $contents, $this->getVisibility())) {
            throw new RuntimeException('Unable to store the image.');
        }

        return $path;
    }
}
