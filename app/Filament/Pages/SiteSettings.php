<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class SiteSettings extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Site settings';

    protected static ?string $title = 'Site settings';

    protected static ?int $navigationSort = 1;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('Settings')
                    ->persistTabInQueryString()
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('General')
                            ->icon(Heroicon::OutlinedHome)
                            ->columns(2)
                            ->schema([
                                TextInput::make('site_name')->label('Restaurant name')->required()->maxLength(50),
                                TextInput::make('tagline')->label('Tagline')->maxLength(80)
                                    ->placeholder('Flame kissed. Charcoal grilled.'),
                                TextInput::make('marquee_text')->label('Red strip text (default)')->columnSpanFull()
                                    ->helperText('Always shows in the red strip at the top. For Eid Mubarak etc., use "Scrolling messages".'),
                            ]),

                        Tab::make('Hero')
                            ->icon(Heroicon::OutlinedSparkles)
                            ->columns(2)
                            ->schema([
                                Textarea::make('hero_title')->label('Big heading')->rows(3)
                                    ->helperText('Each line shows as a separate big line. The 2nd line is gold.'),
                                TextInput::make('hero_button')->label('Button text')->maxLength(30),
                                $this->imageField('hero_image', 'Background photo'),
                            ]),

                        Tab::make('Location & contact')
                            ->icon(Heroicon::OutlinedMapPin)
                            ->columns(2)
                            ->schema([
                                Textarea::make('address')->label('Address')->rows(4)->columnSpanFull()
                                    ->helperText('First line shows big, e.g. "Kebah by Lakeside Junction". Then one line per address line.'),
                                TextInput::make('opening_hours')->label('Opening hours')
                                    ->placeholder('Every day: 12:00 PM - 11:00 PM'),
                                TextInput::make('phone')->label('Phone number')->tel()->placeholder('01XXXXXXXXX'),
                                TextInput::make('whatsapp')->label('WhatsApp number')->tel()->placeholder('8801XXXXXXXXX')
                                    ->helperText('With country code 880, no + or spaces.'),
                                TextInput::make('email')->label('Email')->email(),
                                TextInput::make('map_url')->label('Google Maps link')->url()->columnSpanFull()
                                    ->helperText('Google Maps → your restaurant → Share → Copy link. Leave empty to use the address.'),
                            ]),

                        Tab::make('Music')
                            ->icon(Heroicon::OutlinedMusicalNote)
                            ->columns(2)
                            ->schema([
                                Repeater::make('music_playlist')
                                    ->label('Songs')
                                    ->schema([
                                        FileUpload::make('file')
                                            ->label('Song file')
                                            ->disk('site')
                                            ->directory('audio')
                                            ->acceptedFileTypes([
                                                'audio/mpeg', 'audio/mp3', 'audio/mp4', 'audio/x-m4a',
                                                'audio/aac', 'audio/ogg', 'audio/wav', 'audio/x-wav',
                                            ])
                                            ->maxSize(10240)
                                            ->required(),
                                        TextInput::make('title')
                                            ->label('Song name (optional)')
                                            ->maxLength(60),
                                    ])
                                    ->defaultItems(0)
                                    ->maxItems(30)
                                    ->grid(['default' => 1, 'md' => 2])
                                    ->reorderable()
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                                    ->addActionLabel('+ Add a song')
                                    ->columnSpanFull()
                                    ->helperText('MP3 is best, max 10 MB each. Songs play one after another, only on the home page. Delete a song with the 🗑 button, then save.'),
                                Toggle::make('music_shuffle')
                                    ->label('Shuffle songs (random order)')
                                    ->default(true),
                                Toggle::make('music_enabled')
                                    ->label('Play music on the website')
                                    ->default(true),
                                TextInput::make('music_volume')
                                    ->label('Volume')
                                    ->numeric()
                                    ->minValue(5)
                                    ->maxValue(100)
                                    ->suffix('%')
                                    ->default(35),
                            ]),
                    ]),
            ]);
    }
}
