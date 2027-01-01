<?php

namespace App\Filament\Resources\LegalDocuments\Schemas;

use App\Enums\LegalCatalog;
use App\Enums\RatificationStatus;
use App\Filament\Forms\Components\SeoSection;
use App\Filament\Resources\Organizations\OrganizationResource;
use App\Models\LegalDocument;
use App\Models\Organization;
use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InternationalInstrumentForm
{
    public static function configure(Schema $schema, LegalCatalog $catalog): Schema
    {
        $isTreaty = $catalog === LegalCatalog::Treaties;

        return $schema->columns(['lg' => 3])->components([
            Section::make(__($isTreaty ? 'Treaty information' : 'Agreement information'))->columnSpan(['lg' => 2])->columns(2)->schema([
                TextInput::make('title')->label(__('Title'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar'))->columnSpanFull(),
                TextInput::make('document_number')->label(__($isTreaty ? 'Treaty number' : 'Agreement number'))->maxLength(32),
                TextInput::make('signed_year')->label(__('Signing year'))->required()->integer()->minValue(1)->maxValue(9999),
                TextInput::make('subject')->label(__($isTreaty ? 'Treaty subject' : 'Agreement subject'))->maxLength(255)->translatable(),
                Select::make('ratification_status')->label(__('Ratification status'))
                    ->options(RatificationStatus::class)->enum(RatificationStatus::class),
                Textarea::make('summary')->label(__('Summary'))->maxLength(1000)->rows(4)->translatable()->columnSpanFull(),
            ]),
            Group::make()->schema([
                Section::make(__('Classification information'))->compact()->schema([
                    ClassificationSelect::make($catalog, __($isTreaty ? 'Treaty category' : 'Agreement category')),
                    ClassificationSelect::make($catalog, __($isTreaty ? 'Treaty type' : 'Agreement type'), type: true),
                    Select::make('issuing_organization_id')->label(__('Issuing authority'))
                        ->relationship('issuingOrganization', 'name')
                        ->getOptionLabelFromRecordUsing(fn (Organization $record): string => $record->name)
                        ->searchable(['name->ar', 'name->en'])
                        ->createOptionForm(OrganizationResource::form(...))
                        ->createOptionAction(fn (Action $action): Action => $action->authorize(OrganizationResource::canCreate(...))),
                    Select::make('agreementParties')->label(__($isTreaty ? 'Treaty parties' : 'Agreement parties'))
                        ->multiple()->relationship('agreementParties', 'name')
                        ->getOptionLabelFromRecordUsing(fn (Organization $record): string => $record->name)
                        ->searchable(['name->ar', 'name->en'])
                        ->createOptionForm(OrganizationResource::form(...))
                        ->createOptionAction(fn (Action $action): Action => $action->authorize(OrganizationResource::canCreate(...)))
                        ->nestedRecursiveRules(['integer', 'exists:organizations,id'])
                        ->required(),
                ]),
                Section::make(__('Publication'))->compact()->schema([
                    TextInput::make('slug')->label(__('Permalink'))->required()->maxLength(120)
                        ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->notIn([LegalDocument::CONSTITUTION])->unique(ignoreRecord: true),
                    Toggle::make('published')->label(__('Published'))->default(false),
                    FileUpload::make('pdf_path')->label(__('PDF file'))->disk('local')->directory($catalog->value)
                        ->visibility('private')->acceptedFileTypes(['application/pdf'])->maxSize(20480)->preventFilePathTampering(),
                ]),
            ]),
            SeoSection::make(),
        ]);
    }
}
