<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class Settings extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string $view = 'filament.pages.settings';
    protected static ?string $navigationLabel = 'General Settings';
    protected static ?string $navigationGroup = 'CMS';

    public ?array $data = [];

    public function mount(): void
    {
        $setting = Setting::first();

        $this->form->fill([
            'company_name' => $setting?->company_name ?? 'My Company',
            'founder_name' => $setting?->founder_name ?? 'John Doe',
            'contact_numbers' => collect($setting?->contact_numbers ?? ['+1234567890'])
                ->map(fn($number) => ['number' => $number])
                ->toArray(),
            'emails' => collect($setting?->emails ?? ['info@company.com'])
                ->map(fn($email) => ['email' => $email])
                ->toArray(),
            'address' => $setting?->address,
            'office_timing' => $setting?->office_timing,
            'map_url' => $setting?->map_url,
            'whatsapp_number' => $setting?->whatsapp_number,
            'facebook' => $setting?->facebook,
            'instagram' => $setting?->instagram,
            'twitter' => $setting?->twitter,
            'linkedin' => $setting?->linkedin,
            'youtube' => $setting?->youtube,
            'google_analytics_code' => $setting?->google_analytics_code,
            'company_logo' => $setting?->company_logo,
            'favicon' => $setting?->favicon,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Company Information')
                    ->schema([
                        Forms\Components\TextInput::make('company_name')
                            ->label('Company Name'),

                        Forms\Components\FileUpload::make('company_logo')
                            ->label('Company Logo')
                            ->image()
                            ->directory('settings')
                            ->imageEditor(),

                        Forms\Components\FileUpload::make('favicon')
                            ->label('Favicon')
                            ->image()
                            ->directory('settings')
                            ->imageEditor(),

                        Forms\Components\TextInput::make('founder_name')
                            ->label('Founder Name'),
                    ])->columns(2),

                Forms\Components\Section::make('Contact Information')
                    ->schema([
                        Forms\Components\Repeater::make('contact_numbers')
                            ->label('Contact Numbers')
                            ->schema([
                                Forms\Components\TextInput::make('number')
                                    ->label('Phone Number'),
                            ])
                            ->columns(1)
                            ->defaultItems(1),

                        Forms\Components\Repeater::make('emails')
                            ->label('Emails')
                            ->schema([
                                Forms\Components\TextInput::make('email')
                                    ->email()
                                    ->label('Email Address'),
                            ])
                            ->columns(1)
                            ->defaultItems(1),

                        Forms\Components\Textarea::make('address')->label('Address'),
                        Forms\Components\Textarea::make('office_timing')->label('Office Timing'),
                        Forms\Components\TextInput::make('map_url')->label('Map URL'),
                        Forms\Components\TextInput::make('whatsapp_number')->label('WhatsApp Number'),
                    ])->columns(2),

                Forms\Components\Section::make('Social Media')
                    ->schema([
                        Forms\Components\TextInput::make('facebook')->label('Facebook URL'),
                        Forms\Components\TextInput::make('instagram')->label('Instagram URL'),
                        Forms\Components\TextInput::make('twitter')->label('Twitter URL'),
                        Forms\Components\TextInput::make('linkedin')->label('LinkedIn URL'),
                        Forms\Components\TextInput::make('youtube')->label('YouTube URL'),
                    ])->columns(2),

                Forms\Components\Section::make('Analytics / Custom Code')
                    ->schema([
                        Forms\Components\Textarea::make('google_analytics_code')
                            ->label('Google Analytics / Custom Code')
                            ->rows(6)
                            ->columnSpanFull(),
                    ]),

            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        // Flatten repeaters for saving as array
        $state['contact_numbers'] = array_column($state['contact_numbers'] ?? [], 'number');
        $state['emails'] = array_column($state['emails'] ?? [], 'email');

        Setting::updateOrCreate(['id' => 1], $state);

        Notification::make()
            ->title('Settings saved successfully!')
            ->success()
            ->send();
    }
}
