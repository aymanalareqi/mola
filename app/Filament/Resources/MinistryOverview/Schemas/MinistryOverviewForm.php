<?php

namespace App\Filament\Resources\MinistryOverview\Schemas;

use App\Enums\MinistryPage;
use App\Filament\Forms\Components\SeoSection;
use App\Filament\Forms\Components\SvgUpload;
use App\Mason\MinistrySection;
use App\Models\ContentPage;
use Awcodes\Mason\Mason;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;

class MinistryOverviewForm
{
    public static function configure(Schema $schema): Schema
    {
        $missing = $schema->getOperation() === 'create' ? self::missingPages() : [];

        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Page information'))
                ->columnSpan(['lg' => 2])->schema([
                    TextInput::make('title')->label(__('Title'))->maxLength(255)
                        ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                    Textarea::make('summary')->label(__('Summary'))->rows(3)->maxLength(1000)->translatable(),
                ]),
            Section::make(__('Page settings'))->compact()->schema([
                Select::make('preset')->label(__('Ministry page'))
                    ->placeholder(__('Custom page'))->options($missing)
                    ->visible($missing !== [])
                    ->in(array_keys($missing))->unique(column: 'slug')->live(),
                TextInput::make('slug')->label(__('Permalink'))->required()->maxLength(150)
                    ->visible(fn (?ContentPage $record, Get $get): bool => $record?->ministryPage() === null && ($missing === [] || blank($get('preset'))))
                    ->prefix('/ministry/')->extraAttributes(['dir' => 'ltr'])->extraInputAttributes(['dir' => 'ltr'])
                    ->placeholder('our-history')
                    ->helperText(__('Use lowercase letters or Arabic letters, numbers and hyphens.'))
                    ->regex('/\A[\p{Ll}\p{Lo}\pN]+(?:-[\p{Ll}\p{Lo}\pN]+)*\z/u')
                    ->notIn(MinistryPage::reservedSlugs())->unique(ignoreRecord: true)
                    ->validationMessages(['not_in' => __('This ministry address is reserved.')]),
                TextEntry::make('public_path')->label(__('Permalink'))->extraAttributes(['dir' => 'ltr'])
                    ->visible(fn (?ContentPage $record): bool => $record?->ministryPage() !== null)
                    ->state(fn (ContentPage $record): string => $record->publicPath()),
                SvgUpload::make('icon_path')->label(__('Page icon'))
                    ->directory(ContentPage::ICON_DIRECTORY)->preventFilePathTampering(),
                Toggle::make('published')->label(__('Published'))->default(false),
            ]),
            Section::make(__('Page content'))->columnSpanFull()->schema([
                Mason::make('content')->hiddenLabel()
                    ->bricks(Arr::except(MinistrySection::bricks(), ['empty']))
                    ->previewLayout('mason.preview')->columnSpanFull(),
            ]),
            SeoSection::make(),
        ]);
    }

    /** @return array<string, string> */
    private static function missingPages(): array
    {
        $existing = ContentPage::query()->whereIn('slug', array_column(MinistryPage::cases(), 'value'))->pluck('slug');
        $options = [];
        foreach (MinistryPage::cases() as $page) {
            if (! $existing->contains($page->value)) {
                $options[$page->value] = $page->getLabel().' (/ministry'.$page->path().')';
            }
        }

        return $options;
    }
}
