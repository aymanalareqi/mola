<?php

use App\Filament\Resources\Admins\AdminResource;
use App\Filament\Resources\Agreements\AgreementResource;
use App\Filament\Resources\Agreements\Resources\AgreementChapters\AgreementChapterResource;
use App\Filament\Resources\AwarenessMessages\AwarenessMessageResource;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\ElectronicServiceRequests\ElectronicServiceRequestResource;
use App\Filament\Resources\ElectronicServices\ElectronicServiceResource;
use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\GalleryAlbums\GalleryAlbumResource;
use App\Filament\Resources\GalleryVideos\GalleryVideoResource;
use App\Filament\Resources\GazetteIssues\GazetteIssueResource;
use App\Filament\Resources\GazettePurchases\GazettePurchaseResource;
use App\Filament\Resources\HomeQuickLinks\HomeQuickLinkResource;
use App\Filament\Resources\HomeSlides\HomeSlideResource;
use App\Filament\Resources\Laws\LawResource;
use App\Filament\Resources\Laws\Resources\LawChapters\LawChapterResource;
use App\Filament\Resources\LegalDocuments\LegalDocumentResource;
use App\Filament\Resources\LegalSections\LegalSectionResource;
use App\Filament\Resources\LegalSections\Resources\LegalArticles\ArticleChapterResource;
use App\Filament\Resources\LegalSections\Resources\LegalArticles\LegalArticleResource;
use App\Filament\Resources\LegislationCategories\LegislationCategoryResource;
use App\Filament\Resources\LegislationDocumentTypes\LegislationDocumentTypeResource;
use App\Filament\Resources\LibraryCategories\LibraryCategoryResource;
use App\Filament\Resources\LibraryItems\LibraryItemResource;
use App\Filament\Resources\MinistryOverview\MinistryOverviewResource;
use App\Filament\Resources\News\NewsResource;
use App\Filament\Resources\Organizations\OrganizationResource;
use App\Filament\Resources\PaymentMethods\PaymentMethodResource;
use App\Filament\Resources\PressReleases\PressReleaseResource;
use App\Filament\Resources\Publications\PublicationResource;
use App\Filament\Resources\Regulations\RegulationResource;
use App\Filament\Resources\Regulations\Resources\RegulationChapters\RegulationChapterResource;
use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\Treaties\Resources\TreatyChapters\TreatyChapterResource;
use App\Filament\Resources\Treaties\TreatyResource;
use App\Models\Admin;
use App\Policies\LegislationCategoryPolicy;
use App\Policies\LegislationDocumentTypePolicy;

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
    'custom_permissions' => [
        ...LegislationCategoryPolicy::permissionLabels(),
        ...LegislationDocumentTypePolicy::permissionLabels(),
    ],
    'resources' => [
        'subject' => 'model',
        'manage' => [
            RoleResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            HomeSlideResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            HomeQuickLinkResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            NewsResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            EventResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            GalleryVideoResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            GalleryAlbumResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            PressReleaseResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            AwarenessMessageResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            GazetteIssueResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            GazettePurchaseResource::class => ['viewAny', 'view', 'update'],
            PaymentMethodResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            PublicationResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            LibraryItemResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            LibraryCategoryResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            MinistryOverviewResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            LegalDocumentResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            OrganizationResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
            ContactMessageResource::class => ['viewAny', 'view', 'update'],
            ElectronicServiceRequestResource::class => ['viewAny', 'view', 'update'],
            ElectronicServiceResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
        ],
        'exclude' => [
            LegislationCategoryResource::class, LegislationDocumentTypeResource::class,
            AdminResource::class, LawResource::class, LawChapterResource::class, LegalSectionResource::class,
            ArticleChapterResource::class, LegalArticleResource::class,
            RegulationResource::class, RegulationChapterResource::class,
            AgreementResource::class, AgreementChapterResource::class,
            TreatyResource::class, TreatyChapterResource::class,
        ],
    ],
    'localization' => [
        'enabled' => true,
        'key' => 'shield',
    ],
];
