<?php

namespace App\Providers\Filament;

use Alareqi\FilamentTranslatableFields\FilamentTranslatableFieldsPlugin;
use App\Enums\AdminNavigationGroup;
use App\Filament\Actions\UpdateProfilePassword;
use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Pages\Auth\Login;
use App\Filament\Resources\LegislationCategories\LegislationCategoryResource;
use App\Filament\Resources\LegislationDocumentTypes\LegislationDocumentTypeResource;
use App\Models\Admin;
use App\Models\ElectronicServiceRequest;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->authGuard(Admin::GUARD)
            ->login(Login::class)
            ->profile(EditProfile::class, isSimple: false)
            ->multiFactorAuthentication([
                AppAuthentication::make()->recoverable(),
            ])
            ->userMenuItems([
                'update-password' => fn () => UpdateProfilePassword::make(),
            ])
            ->defaultThemeMode(ThemeMode::Light)
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->brandName(fn (): string => __('Ministry of Legal Affairs'))
            ->brandLogo(fn (): string => asset('images/mola/logo-light.svg'))
            ->darkModeBrandLogo(fn (): string => asset('images/mola/logo-dark.svg'))
            ->brandLogoHeight('2.5rem')
            ->favicon(fn (): string => asset('images/mola/emblem.svg'))
            ->font('IBM Plex Sans Arabic')
            ->colors([
                'primary' => array_replace(Color::hex('#C8102E'), [
                    500 => '#D11C38',
                    600 => '#C8102E',
                ]),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->authenticatedRoutes(function (): void {
                Route::get('service-requests/{serviceRequest}/attachments/{field}', function (ElectronicServiceRequest $serviceRequest, int $field): StreamedResponse {
                    Gate::authorize('view', $serviceRequest);

                    return $serviceRequest->downloadAttachment($field);
                })->whereNumber(['serviceRequest', 'field'])->name('service-requests.attachment');
                Route::get('legislation-classifications', function (): RedirectResponse {
                    foreach ([LegislationCategoryResource::class, LegislationDocumentTypeResource::class] as $resource) {
                        if ($resource::canAccess()) {
                            return redirect()->to($resource::getUrl());
                        }
                    }

                    abort(403);
                })->name('legislation-classifications.legacy');
            })
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->plugin(FilamentTranslatableFieldsPlugin::make()->supportedLocales([
                'ar' => 'العربية',
                'en' => 'English',
            ]))
            ->plugin(FilamentShieldPlugin::make()
                ->navigationGroup(AdminNavigationGroup::UsersRoles)
                ->localizePermissionLabels())
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
