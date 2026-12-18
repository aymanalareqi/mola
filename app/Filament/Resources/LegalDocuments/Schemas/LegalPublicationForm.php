<?php

namespace App\Filament\Resources\LegalDocuments\Schemas;

use App\Enums\LegalCatalog;
use App\Filament\Resources\LawCategories\LawCategoryResource;
use App\Filament\Resources\Organizations\OrganizationResource;
use App\Filament\Resources\Organizations\Schemas\OrganizationForm;
use App\Filament\Resources\RegulationTypes\RegulationTypeResource;
use App\Models\LawCategory;
use App\Models\LegalDocument;
use App\Models\Organization;
use App\Models\RegulationType;
use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class LegalPublicationForm
{
    public static function configure(Schema $schema, LegalCatalog $catalog): Schema
    {
        $isRegulation = $catalog === LegalCatalog::Regulations;
        $categoryResource = $isRegulation ? RegulationTypeResource::class : LawCategoryResource::class;
        $categoryModel = $catalog->categoryModel();

        return $schema->components([
            Section::make($isRegulation ? __('Regulation information') : __('Law information'))->columnSpanFull()->columns(2)->schema([
                TextInput::make('title')->label(__('Title'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                TextInput::make('slug')->label(__('Permalink'))->required()->maxLength(120)
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->notIn([LegalDocument::CONSTITUTION])->unique(ignoreRecord: true),
                Select::make($catalog->categoryColumn())->label($categoryResource::getModelLabel())
                    ->relationship($catalog->categoryRelationship(), 'name')
                    ->getOptionLabelFromRecordUsing(fn (LawCategory|RegulationType $record): string => $record->name)
                    ->searchable(['name->ar', 'name->en'])
                    ->createOptionForm($categoryResource::form(...))
                    ->createOptionAction(fn (Action $action): Action => $action->authorize($categoryResource::canCreate(...)))
                    ->editOptionForm($categoryResource::form(...))
                    ->editOptionAction(fn (Action $action): Action => $action->authorize(function (Select $component) use ($categoryModel, $categoryResource): bool {
                        $record = $component->getSelectedRecord();

                        return $record instanceof $categoryModel && $categoryResource::canEdit($record);
                    }))
                    ->required(),
                Select::make('issuing_organization_id')->label(__('Issuing authority'))
                    ->relationship('issuingOrganization', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Organization $record): string => $record->name)
                    ->searchable(['name->ar', 'name->en'])
                    ->createOptionForm(OrganizationForm::configure(...))
                    ->createOptionAction(fn (Action $action): Action => $action->authorize(OrganizationResource::canCreate(...)))
                    ->editOptionForm(OrganizationForm::configure(...))
                    ->editOptionAction(fn (Action $action): Action => $action->authorize(function (Select $component): bool {
                        $record = $component->getSelectedRecord();

                        return $record instanceof Organization && OrganizationResource::canEdit($record);
                    }))
                    ->required(),
                TextInput::make('document_number')->label($isRegulation ? __('Regulation number') : __('Law number'))->required()->maxLength(32),
                TextInput::make('issued_year')->label(__('Issue year'))->required()->integer()->minValue(1)->maxValue(9999),
                ...($isRegulation ? [
                    Select::make('implemented_law_id')->label(__('Implemented law'))
                        ->relationship('implementedLaw', 'title', modifyQueryUsing: self::scopeImplementedLaws(...))
                        ->getOptionLabelFromRecordUsing(fn (LegalDocument $record): string => $record->title)
                        ->searchable(['title->ar', 'title->en', 'document_number'])
                        ->nullable()
                        ->scopedExists(column: 'id', modifyQueryUsing: self::scopeImplementedLaws(...)),
                ] : []),
                Textarea::make('summary')->label(__('Summary'))->maxLength(1000)->translatable()->columnSpanFull(),
                FileUpload::make('pdf_path')->label(__('PDF file'))->disk('local')->directory($catalog->value)
                    ->visibility('private')->acceptedFileTypes(['application/pdf'])->maxSize(20480)->preventFilePathTampering(),
                Toggle::make('is_active')->label(__('Published'))->default(false),
            ]),
        ]);
    }

    /**
     * @param  Builder<LegalDocument>  $query
     * @return Builder<LegalDocument>
     */
    private static function scopeImplementedLaws(Builder $query): Builder
    {
        return $query->laws();
    }
}
