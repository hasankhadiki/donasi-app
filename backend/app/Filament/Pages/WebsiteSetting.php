<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use UnitEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

class WebsiteSetting extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.website-setting';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static String|UnitEnum|null $navigationGroup = 'System';

    protected static ?int $navigationSort = 99;

    public ?array $data = [];


    protected array $imageFields = [
        'site_logo',
        'site_favicon',
        'seo_image',
    ];

    public function mount(): void
    {
        $raw = Setting::pluck('value', 'key')->toArray();

        // Convert string 'true'/'false' back to boolean for Toggle fields
        $booleanFields = [
            'site_maintenance',
            'midtrans_is_enabled',
            'midtrans_is_production',
        ];

        foreach ($booleanFields as $field) {
            if (isset($raw[$field])) {
                $raw[$field] = $raw[$field] === 'true';
            }
        }

        $this->data = $raw;
        $this->form->fill($this->data);
    }


    protected function getFormStatePath(): string
    {
        return 'data';
    }

    protected function hasFullWidthFormActions(): bool
    {
        return true;
    }


    protected function getFormSchema(): array
    {
        return [
            Tabs::make('Settings')
                ->tabs([
                    // Tab General
                    Tab::make('General')
                        ->icon('heroicon-o-information-circle')
                        ->schema([
                            Section::make('Site Information')
                                ->schema([
                                    TextInput::make('site_name')
                                        ->label('Site Name')
                                        ->required()
                                        ->placeholder('Nama Website Donasi'),

                                    Textarea::make('site_description')
                                        ->label('Site Description')
                                        ->rows(3)
                                        ->placeholder('Deskripsi singkat tentang website'),

                                    TextInput::make('site_tagline')
                                        ->label('Tagline')
                                        ->placeholder('Slogan website'),

                                    FileUpload::make('site_logo')
                                        ->label('Logo')
                                        ->image()
                                        ->directory('settings')
                                        ->imageEditor()
                                        ->columnSpanFull(),

                                    FileUpload::make('site_favicon')
                                        ->label('Favicon')
                                        ->image()
                                        ->directory('settings')
                                        ->acceptedFileTypes(['image/x-icon', 'image/png'])
                                        ->columnSpanFull(),
                                ])
                                ->columns(2),
                        ]),

                    // Tab Contact
                    Tab::make('Contact')
                        ->icon('heroicon-o-phone')
                        ->schema([
                            Section::make('Contact Information')
                                ->schema([
                                    TextInput::make('contact_email')
                                        ->label('Email')
                                        ->email()
                                        ->placeholder('info@example.com'),

                                    TextInput::make('contact_phone')
                                        ->label('Phone')
                                        ->tel()
                                        ->placeholder('+62 812 3456 7890'),

                                    TextInput::make('contact_whatsapp')
                                        ->label('WhatsApp')
                                        ->tel()
                                        ->placeholder('+62 812 3456 7890'),

                                    Textarea::make('contact_address')
                                        ->label('Address')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                ])
                                ->columns(2),
                        ]),

                    // Tab Bank
                    Tab::make('Bank Accounts')
                        ->icon('heroicon-o-building-library')
                        ->schema([
                            Section::make('Bank Account 1')
                                ->schema([
                                    TextInput::make('bank_name_1')
                                        ->label('Bank Name')
                                        ->placeholder('BCA'),

                                    TextInput::make('bank_account_number_1')
                                        ->label('Account Number')
                                        ->placeholder('1234567890'),

                                    TextInput::make('bank_account_name_1')
                                        ->label('Account Name')
                                        ->placeholder('Yayasan Donasi'),
                                ])
                                ->columns(3),

                            Section::make('Bank Account 2')
                                ->schema([
                                    TextInput::make('bank_name_2')
                                        ->label('Bank Name')
                                        ->placeholder('Mandiri'),

                                    TextInput::make('bank_account_number_2')
                                        ->label('Account Number')
                                        ->placeholder('0987654321'),

                                    TextInput::make('bank_account_name_2')
                                        ->label('Account Name')
                                        ->placeholder('Yayasan Donasi'),
                                ])
                                ->columns(3)
                                ->collapsible(),

                            Section::make('Bank Account 3')
                                ->schema([
                                    TextInput::make('bank_name_3')
                                        ->label('Bank Name')
                                        ->placeholder('BNI'),

                                    TextInput::make('bank_account_number_3')
                                        ->label('Account Number')
                                        ->placeholder('1122334455'),

                                    TextInput::make('bank_account_name_3')
                                        ->label('Account Name')
                                        ->placeholder('Yayasan Donasi'),
                                ])
                                ->columns(3)
                                ->collapsible(),
                        ]),

                    // Tab Social Media
                    Tab::make('Social Media')
                        ->icon('heroicon-o-share')
                        ->schema([
                            Section::make('Social Media Links')
                                ->schema([
                                    TextInput::make('social_facebook')
                                        ->label('Facebook')
                                        ->url()
                                        ->placeholder('https://facebook.com/username'),

                                    TextInput::make('social_instagram')
                                        ->label('Instagram')
                                        ->url()
                                        ->placeholder('https://instagram.com/username'),

                                    TextInput::make('social_twitter')
                                        ->label('Twitter/X')
                                        ->url()
                                        ->placeholder('https://twitter.com/username'),

                                    TextInput::make('social_youtube')
                                        ->label('YouTube')
                                        ->url()
                                        ->placeholder('https://youtube.com/@username'),

                                    TextInput::make('social_linkedin')
                                        ->label('LinkedIn')
                                        ->url()
                                        ->placeholder('https://linkedin.com/company/name'),

                                    TextInput::make('social_tiktok')
                                        ->label('TikTok')
                                        ->url()
                                        ->placeholder('https://tiktok.com/@username'),
                                ])
                                ->columns(2),
                        ]),

                    // Tab SEO
                    Tab::make('SEO')
                        ->icon('heroicon-o-magnifying-glass')
                        ->schema([
                            Section::make('SEO Settings')
                                ->schema([
                                    TextInput::make('seo_title')
                                        ->label('Meta Title')
                                        ->placeholder('Website Donasi Terpercaya')
                                        ->maxLength(60),

                                    Textarea::make('seo_description')
                                        ->label('Meta Description')
                                        ->rows(3)
                                        ->maxLength(160)
                                        ->placeholder('Platform donasi online terpercaya untuk membantu sesama'),

                                    TagsInput::make('seo_keywords')
                                        ->label('Keywords')
                                        ->placeholder('donasi, charity, sedekah')
                                        ->separator(','),

                                    FileUpload::make('seo_image')
                                        ->label('OG Image (Social Media)')
                                        ->image()
                                        ->directory('settings')
                                        ->helperText('Rekomendasi: 1200x630px')
                                        ->columnSpanFull(),
                                ])
                                ->columns(2),
                        ]),

                    // Tab Midtrans
                    Tab::make('Midtrans')
                        ->icon('heroicon-o-credit-card')
                        ->schema([
                            Section::make('Midtrans Configuration')
                                ->schema([
                                    Toggle::make('midtrans_is_enabled')
                                        ->label('Enable Midtrans Payment')
                                        ->helperText('Enable to activate Midtrans as payment gateway')
                                        ->columnSpanFull(),

                                    Toggle::make('midtrans_is_production')
                                        ->label('Production Mode')
                                        ->helperText('Disable to use Sandbox/Testing environment')
                                        ->columnSpanFull(),

                                    TextInput::make('midtrans_server_key')
                                        ->label('Server Key')
                                        ->password()
                                        ->revealable()
                                        ->placeholder('SB-Mid-server-xxxxxxxxxxxx'),

                                    TextInput::make('midtrans_client_key')
                                        ->label('Client Key')
                                        ->password()
                                        ->revealable()
                                        ->placeholder('SB-Mid-client-xxxxxxxxxxxx'),
                                ])
                                ->columns(2),

                            Section::make('Donation Fee')
                                ->schema([
                                    Select::make('donation_fee_type')
                                        ->label('Fee Type')
                                        ->options([
                                            'percent' => 'Persentase (%)',
                                            'flat'    => 'Nominal (Rp)',
                                        ])
                                        ->required(),

                                    TextInput::make('donation_fee')
                                        ->label('Fee Amount')
                                        ->numeric()
                                        ->minValue(0)
                                        ->placeholder('5')
                                        ->helperText('Enter percentage value or flat amount in Rupiah'),
                                ])
                                ->columns(2),
                        ]),

                    // Tab Email
                    Tab::make('Email')
                        ->icon('heroicon-o-envelope')
                        ->schema([
                            Section::make('Mail Configuration')
                                ->description('Configure SMTP settings for outgoing emails.')
                                ->schema([
                                    TextInput::make('mail_mailer')
                                        ->label('Mailer')
                                        ->placeholder('smtp')
                                        ->helperText('e.g. smtp, sendmail, mailgun'),

                                    TextInput::make('mail_host')
                                        ->label('SMTP Host')
                                        ->placeholder('smtp.mailtrap.io'),

                                    TextInput::make('mail_port')
                                        ->label('SMTP Port')
                                        ->numeric()
                                        ->placeholder('2525'),

                                    TextInput::make('mail_encryption')
                                        ->label('Encryption')
                                        ->placeholder('tls or ssl')
                                        ->helperText('Leave blank if not required'),

                                    TextInput::make('mail_username')
                                        ->label('Username')
                                        ->placeholder('your_smtp_username'),

                                    TextInput::make('mail_password')
                                        ->label('Password')
                                        ->password()
                                        ->revealable()
                                        ->placeholder('your_smtp_password'),
                                ])
                                ->columns(2),
                        ]),

                    // Tab Other
                    Tab::make('Other')
                        ->icon('heroicon-o-ellipsis-horizontal')
                        ->schema([
                            Section::make('Other Settings')
                                ->schema([
                                    Toggle::make('site_maintenance')
                                        ->label('Maintenance Mode')
                                        ->helperText('Enable to show maintenance page'),

                                    Textarea::make('maintenance_message')
                                        ->label('Maintenance Message')
                                        ->rows(3)
                                        ->placeholder('Website sedang dalam perbaikan'),

                                    TextInput::make('google_analytics_id')
                                        ->label('Google Analytics ID')
                                        ->placeholder('G-XXXXXXXXXX'),

                                    Textarea::make('custom_css')
                                        ->label('Custom CSS')
                                        ->rows(5)
                                        ->columnSpanFull(),

                                    Textarea::make('custom_js')
                                        ->label('Custom JavaScript')
                                        ->rows(5)
                                        ->columnSpanFull(),
                                ])
                                ->columns(2),
                        ]),
                ])
                ->columnSpanFull(),
        ];
    }

    protected function resolveGroup(string $key): string
    {
        return match (true) {
            str_starts_with($key, 'site_') => 'general',
            str_starts_with($key, 'contact_') => 'contact',
            str_starts_with($key, 'bank_') => 'bank',
            str_starts_with($key, 'social_') => 'social',
            str_starts_with($key, 'seo_') => 'seo',
            str_starts_with($key, 'midtrans_') => 'midtrans',
            str_starts_with($key, 'donation_') => 'fee',
            str_starts_with($key, 'mail_') => 'mail',
            in_array($key, ['maintenance_message', 'google_analytics_id', 'custom_css', 'custom_js']) => 'other',
            $key === 'site_maintenance' => 'other',
            default => 'general',
        };
    }

    protected function detectType($value): string
    {
        return match (true) {
            is_array($value) => 'json',
            default => 'text',
        };
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Changes')
                ->icon('heroicon-o-check')
                ->color('primary')
                ->requiresConfirmation()
                ->action('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            $group = $this->resolveGroup($key);

            // Convert boolean to string 'true'/'false'
            if (is_bool($value)) {
                $value = $value ? 'true' : 'false';
                $type = 'boolean';
            } elseif (in_array($key, $this->imageFields)) {
                $type = 'image';
            } else {
                $type = 'text';
            }

            Setting::set(
                $key,
                $value,
                $type,
                $group
            );
        }

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
