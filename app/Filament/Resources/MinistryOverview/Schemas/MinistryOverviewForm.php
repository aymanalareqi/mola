<?php

namespace App\Filament\Resources\MinistryOverview\Schemas;

use App\Enums\MinistryPage;
use App\Filament\Forms\Components\SvgUpload;
use App\Mason\MinistrySection;
use App\Models\ContentPage;
use Awcodes\Mason\Mason;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class MinistryOverviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Page information'))
                ->columnSpan(['lg' => 2])->schema([
                    TextInput::make('title')->label(__('Title'))->maxLength(255)
                        ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                    Textarea::make('summary')->label(__('Summary'))->rows(3)->maxLength(1000)->translatable(),
                ]),
            Section::make(__('Page settings'))->compact()->schema([
                Select::make('slug')->label(__('Ministry page'))->options(MinistryPage::class)
                    ->default(MinistryPage::Overview->value)->rule(Rule::enum(MinistryPage::class))
                    ->required()->unique(ignoreRecord: true)->disabledOn('edit'),
                SvgUpload::make('icon_path')->label(__('Page icon'))
                    ->directory(ContentPage::ICON_DIRECTORY)->preventFilePathTampering(),
                Toggle::make('published')->label(__('Published'))->default(false),
            ]),
            Section::make(__('Page content'))->columnSpanFull()->schema([
                Mason::make('content')->hiddenLabel()->bricks(MinistrySection::bricks())
                    ->previewLayout('mason.preview')->columnSpanFull(),
            ]),
        ]);
    }
}
