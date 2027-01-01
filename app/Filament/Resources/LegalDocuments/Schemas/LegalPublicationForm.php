<?php

namespace App\Filament\Resources\LegalDocuments\Schemas;

use App\Enums\LegalCatalog;
use App\Filament\Forms\Components\SeoSection;
use App\Filament\Resources\Organizations\OrganizationResource;
use App\Filament\Resources\Organizations\Schemas\OrganizationForm;
use App\Models\LegalDocument;
use App\Models\Organization;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class LegalPublicationForm
{
    public static function configure(Schema $schema, LegalCatalog $catalog): Schema
    {
        $isRegulation = $catalog === LegalCatalog::Regulations;
        $isDecision = $catalog === LegalCatalog::Decisions;

        return $schema->columns(['lg' => 3])->components([
            Section::make($catalog->informationLabel())->columnSpan(['lg' => 2])->columns(2)->schema([
                TextInput::make('title')->label(__('Title'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar'))->columnSpanFull(),
                TextInput::make('document_number')->label($catalog->numberLabel())->required()->maxLength(32),
                $isDecision
                    ? DatePicker::make('issued_on')->label(__('Issue date'))->required()
                    : TextInput::make('issued_year')->label(__('Issue year'))->required()->integer()->minValue(1)->maxValue(9999),
                ...($isRegulation ? [
                    Select::make('implemented_law_id')->label(__('Implemented law'))
                        ->relationship('implementedLaw', 'title', modifyQueryUsing: self::scopeImplementedLaws(...))
                        ->getOptionLabelFromRecordUsing(fn (LegalDocument $record): string => $record->title)
                        ->searchable(['title->ar', 'title->en', 'document_number'])
                        ->nullable()
                        ->scopedExists(column: 'id', modifyQueryUsing: self::scopeImplementedLaws(...)),
                ] : []),
                Textarea::make('summary')->label(__('Summary'))->maxLength(1000)->rows(4)->translatable()->columnSpanFull(),
                ...($isDecision ? [
                    Textarea::make('decision_text')->label(__('Decision text'))->rows(12)
                        ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar'))->columnSpanFull(),
                    TextInput::make('source_url')->label(__('Official source'))->url()->rules(['url:http,https'])
                        ->maxLength(2048)->extraInputAttributes(['dir' => 'ltr'])->columnSpanFull(),
                ] : []),
            ]),
            Group::make()->schema([
                Section::make(__('Classification information'))->compact()->schema([
                    ClassificationSelect::make($catalog, $catalog->categoryLabel(), editable: true),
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

    /**
     * @param  Builder<LegalDocument>  $query
     * @return Builder<LegalDocument>
     */
    private static function scopeImplementedLaws(Builder $query): Builder
    {
        return $query->laws();
    }
}
