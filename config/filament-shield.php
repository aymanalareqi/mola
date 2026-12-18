<?php

use App\Filament\Resources\Admins\AdminResource;
use App\Filament\Resources\AgreementCategories\AgreementCategoryResource;
use App\Filament\Resources\Agreements\AgreementResource;
use App\Filament\Resources\Agreements\Resources\AgreementChapters\AgreementChapterResource;
use App\Filament\Resources\AgreementTypes\AgreementTypeResource;
use App\Filament\Resources\GazetteIssues\GazetteIssueResource;
use App\Filament\Resources\HomeQuickLinks\HomeQuickLinkResource;
use App\Filament\Resources\HomeSlides\HomeSlideResource;
use App\Filament\Resources\LawCategories\LawCategoryResource;
use App\Filament\Resources\Laws\LawResource;
use App\Filament\Resources\Laws\Resources\LawChapters\LawChapterResource;
use App\Filament\Resources\LegalDocuments\LegalDocumentResource;
use App\Filament\Resources\LegalSections\LegalSectionResource;
use App\Filament\Resources\MinistryOverview\MinistryOverviewResource;
use App\Filament\Resources\News\NewsResource;
use App\Filament\Resources\Organizations\OrganizationResource;
use App\Filament\Resources\Regulations\RegulationResource;
use App\Filament\Resources\Regulations\Resources\RegulationChapters\RegulationChapterResource;
use App\Filament\Resources\RegulationTypes\RegulationTypeResource;
use App\Filament\Resources\Roles\RoleResource;
use App\Models\Admin;

return [
    'auth_provider_model' => Admin::class,
    'shield_resource' => [
        'slug' => 'shield/roles',
        'show_model_path' => true,
        'cluster' => null,
        'tabs' => [
            'pages' => true,
            'widgets' => true,
            'resources' => true,
            'custom_permissions' => true,
        ],
    ],
    'resources' => [
        'subject' => 'model',
        'manage' => [
            RoleResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            HomeSlideResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            HomeQuickLinkResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            NewsResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            GazetteIssueResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            MinistryOverviewResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            LegalDocumentResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            LawCategoryResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            OrganizationResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            RegulationTypeResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            AgreementCategoryResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            AgreementTypeResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
        ],
        'exclude' => [
            AdminResource::class, LawResource::class, LawChapterResource::class, LegalSectionResource::class,
            RegulationResource::class, RegulationChapterResource::class,
            AgreementResource::class, AgreementChapterResource::class,
        ],
    ],
    'localization' => [
        'enabled' => true,
        'key' => 'shield',
    ],
];
