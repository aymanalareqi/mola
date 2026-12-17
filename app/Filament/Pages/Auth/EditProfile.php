<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\MultiFactor\Contracts\MultiFactorAuthenticationProvider;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            $this->getNameFormComponent(),
            TextInput::make('user_name')
                ->label(__('Username'))
                ->required()
                ->maxLength(255)
                ->scopedUnique(ignoreRecord: true),
            $this->getEmailFormComponent(),
            $this->getCurrentPasswordFormComponent(),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        $authentication = $this->getMultiFactorAuthenticationContentComponent();

        return $schema->components([
            Tabs::make('profile')->tabs(array_filter([
                Tab::make(__('Main Information'))
                    ->icon(Heroicon::User)
                    ->schema([$this->getFormContentComponent()]),
                $authentication,
            ])),
        ]);
    }

    public function getMultiFactorAuthenticationContentComponent(): ?Tab
    {
        if (! Filament::hasMultiFactorAuthentication()) {
            return null;
        }

        return Tab::make(__('filament-panels::auth/pages/edit-profile.multi_factor_authentication.label'))
            ->icon(Heroicon::ShieldCheck)
            ->schema([
                Section::make()
                    ->compact()
                    ->divided()
                    ->secondary()
                    ->schema(array_map(
                        fn (MultiFactorAuthenticationProvider $provider): Group => Group::make($provider->getManagementSchemaComponents())->statePath($provider->getId()),
                        Filament::getMultiFactorAuthenticationProviders(),
                    )),
            ]);
    }
}
