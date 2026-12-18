<?php

namespace App\Filament\Resources\Agreements\Schemas;

use App\Enums\LegalCatalog;
use App\Enums\RatificationStatus;
use App\Filament\Resources\AgreementCategories\AgreementCategoryResource;
use App\Filament\Resources\AgreementTypes\AgreementTypeResource;
use App\Filament\Resources\Organizations\OrganizationResource;
use App\Models\AgreementCategory;
use App\Models\AgreementType;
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

class AgreementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Agreement information'))->columnSpanFull()->columns(2)->schema([
                TextInput::make('title')->label(__('Title'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                TextInput::make('slug')->label(__('Permalink'))->required()->maxLength(120)
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->notIn([LegalDocument::CONSTITUTION])->unique(ignoreRecord: true),
                Select::make('agreement_category_id')->label(__('Agreement category'))
                    ->relationship('agreementCategory', 'name')
                    ->getOptionLabelFromRecordUsing(fn (AgreementCategory $record): string => $record->name)
                    ->searchable(['name->ar', 'name->en'])
                    ->createOptionForm(AgreementCategoryResource::form(...))
                    ->createOptionAction(fn (Action $action): Action => $action->authorize(AgreementCategoryResource::canCreate(...)))
                    ->required(),
                Select::make('agreement_type_id')->label(__('Agreement type'))
                    ->relationship('agreementType', 'name')
                    ->getOptionLabelFromRecordUsing(fn (AgreementType $record): string => $record->name)
                    ->searchable(['name->ar', 'name->en'])
                    ->createOptionForm(AgreementTypeResource::form(...))
                    ->createOptionAction(fn (Action $action): Action => $action->authorize(AgreementTypeResource::canCreate(...)))
                    ->required(),
                Select::make('issuing_organization_id')->label(__('Issuing authority'))
                    ->relationship('issuingOrganization', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Organization $record): string => $record->name)
                    ->searchable(['name->ar', 'name->en'])
                    ->createOptionForm(OrganizationResource::form(...))
                    ->createOptionAction(fn (Action $action): Action => $action->authorize(OrganizationResource::canCreate(...))),
                Select::make('agreementParties')->label(__('Agreement parties'))
                    ->multiple()->relationship('agreementParties', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Organization $record): string => $record->name)
                    ->searchable(['name->ar', 'name->en'])
                    ->createOptionForm(OrganizationResource::form(...))
                    ->createOptionAction(fn (Action $action): Action => $action->authorize(OrganizationResource::canCreate(...)))
                    ->nestedRecursiveRules(['integer', 'exists:organizations,id'])
                    ->required(),
                TextInput::make('document_number')->label(__('Agreement number'))->maxLength(32),
                TextInput::make('signed_year')->label(__('Signing year'))->required()->integer()->minValue(1)->maxValue(9999),
                TextInput::make('subject')->label(__('Agreement subject'))->maxLength(255)->translatable(),
                Select::make('ratification_status')->label(__('Ratification status'))
                    ->options(RatificationStatus::class)->enum(RatificationStatus::class),
                Textarea::make('summary')->label(__('Summary'))->maxLength(1000)->translatable()->columnSpanFull(),
                FileUpload::make('pdf_path')->label(__('PDF file'))->disk('local')->directory(LegalCatalog::Agreements->value)
                    ->visibility('private')->acceptedFileTypes(['application/pdf'])->maxSize(20480)->preventFilePathTampering(),
                Toggle::make('is_active')->label(__('Published'))->default(false),
            ]),
        ]);
    }
}
