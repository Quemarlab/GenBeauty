<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Everything the manager can change about the site without a developer.
 * Form field name => settings key. Add a field here + use setting('key') in a view = new editable value.
 */
class SiteSettings extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Site settings';

    protected static ?string $title = 'Site settings';

    protected string $view = 'filament.pages.site-settings';

    public ?array $data = [];

    /** @var array<string,string> */
    private const MAP = [
        'site_name' => 'site.name', 'site_tagline' => 'site.tagline', 'site_description' => 'site.description',
        'site_logo' => 'site.logo', 'site_favicon' => 'site.favicon', 'site_og_image' => 'site.og_image',
        'hero_title' => 'home.hero_title', 'hero_subtitle' => 'home.hero_subtitle', 'hero_cta_label' => 'home.hero_cta_label', 'hero_image' => 'home.hero_image', 'home_stats' => 'home.stats', 'home_faq' => 'home.faq',
        'contact_email' => 'contact.email', 'contact_phone' => 'contact.phone', 'contact_whatsapp' => 'contact.whatsapp',
        'contact_address' => 'contact.address', 'contact_hours' => 'contact.hours', 'contact_map' => 'contact.map_embed',
        'social_instagram' => 'social.instagram', 'social_facebook' => 'social.facebook', 'social_tiktok' => 'social.tiktok', 'social_youtube' => 'social.youtube',
        'theme_primary' => 'theme.primary', 'theme_accent' => 'theme.accent',
        'travel_fee_kigali' => 'travel.fee_kigali', 'travel_fee_outside' => 'travel.fee_outside',
        'usd_rate' => 'currency.usd_rate', 'group_discounts' => 'pricing.group_discounts',
        'maps_tile_url' => 'maps.tile_url', 'maps_attribution' => 'maps.attribution', 'mail_notify_to' => 'mail.notify_to',
        'google_client_id' => 'auth.google_client_id',
        'analytics_ga' => 'analytics.ga_id', 'analytics_search_console' => 'analytics.search_console',
    ];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'manager']) ?? false;
    }

    public function mount(): void
    {
        $state = [];
        foreach (self::MAP as $field => $key) {
            $state[$field] = Setting::get($key);
        }
        $this->form->fill($state);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Tabs::make()->persistTabInQueryString()->tabs([
                Tab::make('Brand')->icon(Heroicon::OutlinedSparkles)->schema([
                    TextInput::make('site_name')->required(),
                    TextInput::make('site_tagline'),
                    Textarea::make('site_description')->rows(3)->helperText('Default description Google shows for the home page.'),
                    FileUpload::make('site_logo')->image()->disk('public')->directory('brand')->helperText('No logo yet? The site shows the name as a styled wordmark.'),
                    FileUpload::make('site_favicon')->image()->disk('public')->directory('brand'),
                    FileUpload::make('site_og_image')->label('Social share image')->image()->disk('public')->directory('brand')->helperText('1200×630 recommended. Shown when the site is shared on WhatsApp, Facebook…'),
                    ColorPicker::make('theme_primary')->label('Primary colour'),
                    ColorPicker::make('theme_accent')->label('Accent colour'),
                ])->columns(2),
                Tab::make('Home page')->icon(Heroicon::OutlinedHome)->schema([
                    TextInput::make('hero_title')->columnSpanFull(),
                    Textarea::make('hero_subtitle')->rows(2)->columnSpanFull(),
                    TextInput::make('hero_cta_label'),
                    FileUpload::make('hero_image')->image()->disk('public')->directory('brand')->imageEditor(),
                    Repeater::make('home_stats')->label('Numbers strip')->columnSpanFull()->addActionLabel('Add number')->default([])->schema([
                        TextInput::make('value')->numeric()->required()->helperText('For ratings use tenths: 49 shows 4.9'),
                        TextInput::make('suffix')->placeholder('+'),
                        TextInput::make('label')->required()->placeholder('Happy clients'),
                        \Filament\Forms\Components\Toggle::make('decimal')->label('Show as 1 decimal (49 → 4.9)'),
                    ])->columns(4)->collapsible(),
                    Repeater::make('home_faq')->label('Home page FAQ')->columnSpanFull()->addActionLabel('Add question')->default([])->schema([
                        TextInput::make('question')->required(),
                        Textarea::make('answer')->rows(2)->required(),
                    ])->collapsible()->helperText('Leave empty to use the built-in questions.'),
                ])->columns(2),
                Tab::make('Contact')->icon(Heroicon::OutlinedPhone)->schema([
                    TextInput::make('contact_email')->email(),
                    TextInput::make('contact_phone'),
                    TextInput::make('contact_whatsapp')->helperText('International format, digits only, e.g. 254700000000'),
                    TextInput::make('contact_hours'),
                    Textarea::make('contact_address')->rows(2),
                    Textarea::make('contact_map')->label('Google Maps embed URL')->rows(2)->helperText('Maps → Share → Embed a map → copy the src="…" URL.'),
                ])->columns(2),
                Tab::make('Social')->icon(Heroicon::OutlinedShare)->schema([
                    TextInput::make('social_instagram')->url(),
                    TextInput::make('social_facebook')->url(),
                    TextInput::make('social_tiktok')->url(),
                    TextInput::make('social_youtube')->url(),
                ])->columns(2),
                Tab::make('Pricing & travel')->icon(Heroicon::OutlinedBanknotes)->schema([
                    TextInput::make('travel_fee_kigali')->label('Travel fee — client INSIDE Kigali (RWF)')->numeric()->prefix('RWF')->minValue(0)->required()
                        ->helperText('Added when we travel to a client whose pin is inside Kigali.'),
                    TextInput::make('travel_fee_outside')->label('Travel fee — client OUTSIDE Kigali (RWF)')->numeric()->prefix('RWF')->minValue(0)->required(),
                    TextInput::make('usd_rate')->label('USD reference rate (RWF per 1 USD)')->numeric()->minValue(1)->required()
                        ->helperText('Only used to show "≈ $" next to prices as a courtesy. Clients always pay in RWF.'),
                    Repeater::make('group_discounts')->label('Group discounts (custom pricing only)')->columnSpanFull()->addActionLabel('Add discount tier')
                        ->schema([
                            TextInput::make('min_people')->label('From (people)')->numeric()->minValue(2)->required(),
                            TextInput::make('percent')->label('Discount %')->numeric()->minValue(1)->maxValue(90)->suffix('%')->required(),
                        ])->columns(2)->default([]),
                ])->columns(2),
                Tab::make('Email')->icon(Heroicon::OutlinedEnvelope)->schema([
                    TextInput::make('mail_notify_to')->label('Alerts go to')->columnSpanFull()
                        ->helperText('Email addresses (comma separated) that receive new-booking and enquiry alerts. Leave empty to alert every admin and manager.'),
                    \Filament\Schemas\Components\Text::make('Emails are sent from the address configured on the server (.env). Use the "Send test email" button above to check delivery.')->columnSpanFull(),
                ]),
                Tab::make('Maps')->icon(Heroicon::OutlinedMap)->schema([
                    TextInput::make('maps_tile_url')->label('Map tile URL (optional)')->columnSpanFull()->placeholder('https://tile.openstreetmap.org/{z}/{x}/{y}.png')
                        ->helperText('Leave empty to use free OpenStreetMap tiles (no key needed, fine for modest traffic). For heavy traffic paste a provider URL with your key, e.g. MapTiler or Stadia: https://api.maptiler.com/maps/streets-v2/{z}/{x}/{y}.png?key=YOUR_KEY'),
                    TextInput::make('maps_attribution')->label('Map credit text (optional)')->columnSpanFull()->placeholder('© OpenStreetMap contributors'),
                ]),
                Tab::make('Sign-in')->icon(Heroicon::OutlinedKey)->schema([
                    \Filament\Schemas\Components\Text::make(fn () => \App\Http\Controllers\SocialController::enabled()
                        ? '✅ Google sign-in is ON — customers see a working "Continue with Google" button.'
                        : '⚠️ Google sign-in is OFF — the button is visible but tells customers it is coming soon. Paste your Google credentials below to switch it on.')->columnSpanFull(),
                    TextInput::make('google_client_id')->label('Google Client ID')->columnSpanFull()->placeholder('123456789-abc….apps.googleusercontent.com'),
                    TextInput::make('google_client_secret')->label('Google Client secret')->password()->revealable()->columnSpanFull()
                        ->placeholder(fn () => filled(\App\Models\Setting::get('auth.google_client_secret')) ? '•••••••• saved — leave blank to keep it' : 'GOCSPX-…')
                        ->helperText('Stored encrypted. Leave blank to keep the current secret.'),
                    \Filament\Schemas\Components\Text::make(fn () => 'Authorized redirect URI to add in Google Cloud Console (must match exactly): '.route('auth.google.callback'))->columnSpanFull(),
                    \Filament\Schemas\Components\Text::make('Steps: console.cloud.google.com → create a project → APIs & Services → OAuth consent screen (External, add app name + email) → Credentials → Create credentials → OAuth client ID → Web application → paste the redirect URI above → copy the Client ID and secret here.')->columnSpanFull(),
                ]),
                Tab::make('Analytics')->icon(Heroicon::OutlinedChartBar)->schema([
                    TextInput::make('analytics_ga')->label('Google Analytics ID')->placeholder('G-XXXXXXXXXX'),
                    TextInput::make('analytics_search_console')->label('Search Console verification code')->helperText('The content="…" value of the google-site-verification tag.'),
                ])->columns(2),
            ]),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('testEmail')->label('Send test email')->icon('heroicon-o-paper-airplane')->color('gray')
                ->requiresConfirmation()->modalDescription(fn () => 'A test message will be sent to '.auth()->user()->email.'.')
                ->action(function () {
                    $error = \App\Services\Notices::test(auth()->user()->email);
                    $error
                        ? Notification::make()->title('Email failed')->body(mb_strimwidth($error, 0, 220, '…'))->danger()->persistent()->send()
                        : Notification::make()->title('Test email sent')->body('Check '.auth()->user()->email)->success()->send();
                }),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();
        foreach ($state as $field => $value) {
            if (isset(self::MAP[$field])) {
                Setting::put(self::MAP[$field], is_string($value) ? trim($value) : $value);
            }
        }
        // The Google secret is encrypted at rest, and only replaced when a new one is typed.
        if (filled($state['google_client_secret'] ?? null)) {
            Setting::put('auth.google_client_secret', \Illuminate\Support\Facades\Crypt::encryptString(trim($state['google_client_secret'])));
        }
        Notification::make()->title('Settings saved')->success()->send();
    }
}
