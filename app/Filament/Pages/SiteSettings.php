<?php

namespace App\Filament\Pages;

use App\Enums\AdminNavigationGroup;
use App\Filament\Forms\Components\AppRichEditor;
use App\Filament\Forms\Components\SeoSection;
use App\Filament\Forms\Components\SvgUpload;
use App\Models\Admin;
use App\Models\Publication;
use App\Models\Setting;
use App\Support\SiteNavigation;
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
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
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
        'chat' => ['Live chat', 'chatForm'],
        'navigation' => ['Navigation', 'navigationForm'],
        'homepage' => ['Homepage', 'homepageForm'],
        'seo' => ['SEO settings', 'seoForm'],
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
            $values = $settings->group($tab);
            if ($tab === 'navigation') {
                foreach ($values['header_menu'] as &$item) {
                    if (! empty($item['children'])) {
                        $item['kind'] = 'dropdown';
                    }
                }
                unset($item);
            }

            $this->getSchema($formName)?->fill($values);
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

    public function seoForm(Schema $schema): Schema
    {
        $options = ['default' => __('Site defaults')] + array_filter(
            SiteNavigation::defaultDestinations(),
            fn ($key) => ! str_starts_with($key, 'ministry.') && $key !== 'legislation.index',
            ARRAY_FILTER_USE_KEY,
        );

        return $schema->statePath('data.seo')->components([
            Repeater::make('seo_pages')->label(__('SEO settings'))->defaultItems(0)
                ->addActionLabel(__('Add page settings'))->collapsed()->reorderable(false)
                ->itemLabel(fn (array $state) => $options[$state['route'] ?? ''] ?? __('Page'))
                ->schema([
                    Select::make('route')->label(__('Page'))->options($options)->required()->searchable()
                        ->distinct()->disableOptionsWhenSelectedInSiblingRepeaterItems()->live(),
                    ...SeoSection::fields(settings: true),
                ]),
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
            Section::make(__('Website logos'))->columnSpanFull()->columns(2)
                ->description(__('Upload SVG, PNG, WebP, or JPEG logos up to 2 MB. Leave a field empty to use the default logo.'))
                ->schema([
                    $this->logoUpload('header_logo', __('Header logo'), 'site-logos/header'),
                    $this->logoUpload('footer_logo', __('Footer logo'), 'site-logos/footer'),
                ]),
        ]);
    }

    private function logoUpload(string $key, string $label, string $directory): SvgUpload
    {
        return SvgUpload::make($key)->label($label)->allowRasterImages()
            ->disk('uploads')->directory($directory)
            ->preventFilePathTampering(allowFilePathUsing: fn (string $file): bool => Setting::query()
                ->where('group', 'general')->where('key', $key)->first()?->value === $file);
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

    public function chatForm(Schema $schema): Schema
    {
        return $schema->statePath('data.chat')->components([
            AppRichEditor::make('services_intro')->basic()->label(__('Electronic services introduction'))
                ->maxLength(2000)->translatable()->columnSpanFull(),
            Section::make(__('Live chat'))->columnSpanFull()->columns(2)
                ->description(__('Enter the Direct Chat Link from tawk.to for each language.'))
                ->schema([
                    TextInput::make('chat_urls.ar')->label(__('Arabic chat URL'))->required()->url()->maxLength(2048)
                        ->regex(WebsiteSettings::CHAT_URL_PATTERN)->extraInputAttributes(['dir' => 'ltr']),
                    TextInput::make('chat_urls.en')->label(__('English chat URL'))->required()->url()->maxLength(2048)
                        ->regex(WebsiteSettings::CHAT_URL_PATTERN)->extraInputAttributes(['dir' => 'ltr']),
                ]),
        ]);
    }

    public function homepageForm(Schema $schema): Schema
    {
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
                Repeater::make('homepage_indicators')->hiddenLabel()->defaultItems(0)->columns(2)
                    ->addActionLabel(__('Add an indicator'))->schema([
                        TextInput::make('label')->label(__('Label'))->maxLength(80)
                            ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                        TextInput::make('value')->label(__('Value'))->integer()->minValue(0)->maxValue(999999999)->required(),
                        SvgUpload::make('icon')
                            ->label(__('Icon'))
                            ->disk('uploads')
                            ->directory('home-indicators')->preventFilePathTampering()
                            ->required()
                            ->columnSpanFull(),

                    ]),
            ]),
        ]);
    }

    public function navigationForm(Schema $schema): Schema
    {
        return $schema->statePath('data.navigation')->components([
            Section::make(__('Header navigation'))->columnSpanFull()->schema([
                Repeater::make('header_menu')->hiddenLabel()->defaultItems(0)->collapsible()->collapsed()
                    ->itemLabel(fn (array $state): string => WebsiteSettings::translation($state['label'] ?? []))
                    ->addActionLabel(__('Add a link'))->schema([
                        ...$this->navigationLinkFields(allowDropdown: true),
                        $this->navigationLinks()->label(__('Submenu links'))
                            ->visible(fn (Get $get): bool => $get('kind') === 'dropdown')
                            ->minItems(1),
                    ]),
            ]),
            Section::make(__('Footer navigation'))->columnSpanFull()->schema([
                Repeater::make('footer_menu')->hiddenLabel()->defaultItems(0)->collapsible()->collapsed()
                    ->itemLabel(fn (array $state): string => WebsiteSettings::translation($state['label'] ?? []))
                    ->addActionLabel(__('Add a group'))->schema([
                        $this->navigationLabelField(),
                        Toggle::make('enabled')->label(__('Visible'))->default(true),
                        $this->navigationLinks()->label(__('Group links')),
                    ]),
            ]),
        ]);
    }

    private function navigationLinks(): Repeater
    {
        return Repeater::make('children')->defaultItems(0)->collapsible()->collapsed()
            ->itemLabel(fn (array $state): string => WebsiteSettings::translation($state['label'] ?? []))
            ->addActionLabel(__('Add a link'))->schema($this->navigationLinkFields());
    }

    private function navigationLabelField(): Component
    {
        return TextInput::make('label')->label(__('Label'))->maxLength(100)->live(onBlur: true)
            ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar'));
    }

    /** @return list<Component> */
    private function navigationLinkFields(bool $allowDropdown = false): array
    {
        $destinations = SiteNavigation::destinations();

        return [
            $this->navigationLabelField(),
            Toggle::make('enabled')->label(__('Visible'))->default(true),
            Select::make('kind')->label(__('Link type'))->options([
                'internal' => __('Internal page'),
                'external' => __('External link'),
                ...($allowDropdown ? ['dropdown' => __('Dropdown menu'), 'ministry' => __('Published ministry pages')] : []),
            ])->default('internal')->required()->live(),
            Select::make('route')->label(__('Page'))->options($destinations)->searchable()
                ->visible(fn (Get $get): bool => $get('kind') === 'internal')
                ->required()->rule(Rule::in(array_keys($destinations))),
            TextInput::make('url')->label(__('URL'))->maxLength(2048)
                ->visible(fn (Get $get): bool => $get('kind') === 'external')
                ->required()->rule('url:http,https'),
            Toggle::make('new_tab')->label(__('Open in a new tab'))->default(false)
                ->visible(fn (Get $get): bool => $get('kind') === 'external'),
        ];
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
