<?php

namespace App\Filament\Resources\Laws\Schemas;

use App\Filament\Resources\LawCategories\LawCategoryResource;
use App\Filament\Resources\LawCategories\Schemas\LawCategoryForm;
use App\Filament\Resources\Organizations\OrganizationResource;
use App\Filament\Resources\Organizations\Schemas\OrganizationForm;
use App\Models\LawCategory;
use App\Models\LegalDocument;
use App\Models\Organization;
use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LawForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Law information'))->columnSpanFull()->columns(2)->schema([
                TextInput::make('title')->label(__('Title'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                TextInput::make('slug')->label(__('Permalink'))->required()->maxLength(120)
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->notIn([LegalDocument::CONSTITUTION])->unique(ignoreRecord: true),
                Select::make('law_category_id')->label(__('Law category'))
                    ->relationship('lawCategory', 'name')
                    ->getOptionLabelFromRecordUsing(fn (LawCategory $record): string => $record->name)
                    ->searchable(['name->ar', 'name->en'])
                    ->createOptionForm(LawCategoryForm::configure(...))
                    ->createOptionAction(fn (Action $action): Action => $action->authorize(LawCategoryResource::canCreate(...)))
                    ->editOptionForm(LawCategoryForm::configure(...))
                    ->editOptionAction(fn (Action $action): Action => $action->authorize(function (Select $component): bool {
                        $record = $component->getSelectedRecord();

                        return $record instanceof LawCategory && LawCategoryResource::canEdit($record);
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
                TextInput::make('document_number')->label(__('Law number'))->required()->maxLength(32),
                TextInput::make('issued_year')->label(__('Issue year'))->required()->integer()->minValue(1)->maxValue(9999),
                Textarea::make('summary')->label(__('Summary'))->maxLength(1000)->translatable()->columnSpanFull(),
                FileUpload::make('pdf_path')->label(__('PDF file'))->disk('local')->directory(LegalDocument::LAW_PDF_DIRECTORY)
                    ->visibility('private')->acceptedFileTypes(['application/pdf'])->maxSize(20480)->preventFilePathTampering(),
                Toggle::make('is_active')->label(__('Published'))->default(false),
            ]),
        ]);
    }
}
