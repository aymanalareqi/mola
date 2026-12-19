<?php

namespace App\Filament\Pages;

use App\Enums\AdminNavigationGroup;
use App\Models\Admin;
use App\Models\Publication;
use App\Support\SiteSettings as WebsiteSettings;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Config;
use Illuminate\Validation\Rule;
use UnitEnum;

class SiteSettings extends Page
{
    use HasPageShield;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Settings;

    protected string $view = 'filament.pages.site-settings';

    /** @var array<string, mixed> */
    public array $data = [];

    private const array TABS = [
        'general' => ['General settings', 'generalForm'],
        'contact' => ['Contact information', 'contactForm'],
        'social' => ['Social media links', 'socialForm'],
        'homepage' => ['Homepage', 'homepageForm'],
    ];

    public static function getNavigationLabel(): string
    {
        return __('Site settings');
    }

    public function getTitle(): string
    {
        return __('Site settings');
    }

    public static function canAccess(): bool
    {
        $admin = Filament::auth()->user();
        $permission = static::getPagePermission();

        return $admin instanceof Admin && ($admin->isSuperAdmin() || ($permission !== null && $admin->checkPermissionTo($permission, Admin::GUARD)));
    }

    public function mount(): void
    {
        $settings = WebsiteSettings::current();

        foreach (self::TABS as $tab => [, $formName]) {
            $this->getSchema($formName)?->fill($settings->group($tab));
        }
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Site settings')->key('site-settings-tabs')->persistTabInQueryString()->tabs(
                array_map(function (string $key, array $tab): Tab {
                    [$label, $formName] = $tab;

                    return Tab::make(__($label))->key($key)->schema(
                        Schema::make()->key($key.'-settings')->lazyLoaded()->components([
                            Form::make()->key($key.'Form')->schema($this->getSchema($formName))
                                ->livewireSubmitHandler("save('{$key}')")
                                ->footer([
                                    Actions::make([
                                        Action::make('save-'.$key)->label(__('Save'))->submit("save('{$key}')"),
                                    ]),
                                ]),
                        ]),
                    );
                }, array_keys(self::TABS), self::TABS),
            ),
        ]);
    }

    public function generalForm(Schema $schema): Schema
    {
        return $schema->statePath('data.general')->components([
            Section::make(__('General settings'))->columnSpanFull()->schema([
                TextInput::make('site_name')->label(__('Site name'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                Textarea::make('footer_description')->label(__('Footer description'))->rows(3)->maxLength(1200)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
            ]),
        ]);
    }

    public function contactForm(Schema $schema): Schema
    {
        return $schema->statePath('data.contact')->components([
            Section::make(__('Contact information'))->columnSpanFull()->columns(2)->schema([
                TextInput::make('address')->label(__('Address'))->maxLength(255)
                    ->prefixIcon(asset('images/mola/site/contact/location.svg'), isInline: true)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                TextInput::make('working_hours')->label(__('Office hours'))->maxLength(255)
                    ->prefixIcon(asset('images/mola/site/contact/clock.svg'), isInline: true)->translatable(),
                TextInput::make('email')->label(__('Email address'))->email()->required()->maxLength(255)
                    ->prefixIcon(asset('images/mola/site/contact/email.svg'), isInline: true),
                TextInput::make('map_url')->label(__('Map link'))->rule('url:https')->maxLength(2048)
                    ->prefixIcon(asset('images/mola/site/contact/external.svg'), isInline: true),
                Repeater::make('phones')->label(__('Phone numbers'))->columnSpanFull()->defaultItems(0)
                    ->simple(TextInput::make('number')->tel()->required()->maxLength(32)->regex('/\A\+?[0-9][0-9 ().-]*\z/')
                        ->prefixIcon(asset('images/mola/site/contact/phone.svg'), isInline: true)),
            ]),
        ]);
    }

    public function socialForm(Schema $schema): Schema
    {
        $fields = [];

        foreach (Config::array('contact.social') as $platform => $definition) {
            $fields[] = TextInput::make('social_links.'.$platform)->label($definition['name'])
                ->rule('url:https')->maxLength(2048)
                ->prefixIcon(asset('images/mola/site/contact/'.$platform.'.svg'), isInline: true);
        }

        return $schema->statePath('data.social')->components([
            Section::make(__('Social media links'))->columnSpanFull()->columns(2)->schema($fields),
        ]);
    }

    public function homepageForm(Schema $schema): Schema
    {
        $icons = array_map(fn (string $label): string => __($label), WebsiteSettings::HOMEPAGE_INDICATOR_ICONS);

        return $schema->statePath('data.homepage')->components([
            Section::make(__('Featured publications'))->columnSpanFull()->schema([
                Select::make('homepage_publications')->label(__('Publications'))->multiple()->searchable()->maxItems(3)
                    ->getSearchResultsUsing(fn (string $search): array => Publication::query()
                        ->where(fn (Builder $query) => $query->whereLike('title->ar', "%{$search}%")->orWhereLike('title->en', "%{$search}%"))
                        ->orderByDesc('id')->limit(50)->get(['id', 'title'])->mapWithKeys(fn (Publication $publication) => [$publication->id => $publication->title])->all())
                    ->getOptionLabelsUsing(fn (array $values): array => Publication::query()->whereKey($values)
                        ->get(['id', 'title'])->mapWithKeys(fn (Publication $publication) => [$publication->id => $publication->title])->all())
                    ->exists('publications', 'id')
                    ->helperText(__('Leave empty to show the latest three published records.')),
            ]),
            Section::make(__('Ministry indicators'))->columnSpanFull()->schema([
                Repeater::make('homepage_indicators')->hiddenLabel()->defaultItems(0)->columns(3)
                    ->addActionLabel(__('Add an indicator'))->schema([
                        TextInput::make('label')->label(__('Label'))->maxLength(80)
                            ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                        TextInput::make('value')->label(__('Value'))->integer()->minValue(0)->maxValue(999999999)->required(),
                        Select::make('icon')->label(__('Icon'))->options($icons)->required(),
                    ]),
            ]),
            Section::make(__('Awareness messages'))->columnSpanFull()->schema([
                Repeater::make('homepage_awareness')->hiddenLabel()->defaultItems(0)->columns(2)
                    ->addActionLabel(__('Add an awareness message'))->schema([
                        TextInput::make('title')->label(__('Title'))->maxLength(120)
                            ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                        TextInput::make('target_url')->label(__('Destination URL'))->maxLength(2048)
                            ->rule(Rule::anyOf(['url:http,https', 'regex:~\A/(?!/)[^\s\x5c]*\z~u'])),
                        Textarea::make('description')->label(__('Description'))->rows(3)->maxLength(500)
                            ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar'))->columnSpanFull(),
                    ]),
            ]),
        ]);
    }

    public function save(string $tab): void
    {
        abort_unless(static::canAccess(), 403);
        abort_unless(isset(self::TABS[$tab]), 404);

        $schema = $this->getSchema(self::TABS[$tab][1]);
        abort_if($schema === null, 404);

        WebsiteSettings::save($tab, $schema->getState());

        Notification::make()->success()->title(__('Settings saved'))->send();
    }
}
