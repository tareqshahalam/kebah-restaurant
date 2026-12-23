<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class AboutPage extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;
    protected static string|UnitEnum|null $navigationGroup = 'Website';
    protected static ?string $navigationLabel = 'About us';
    protected static ?string $title = 'About us';
    protected static ?string $slug = 'about-us';
    protected static ?int $navigationSort = 2;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Story')
                    ->description('The "About" part of the website.')
                    ->schema([
                        Textarea::make('about_title')->label('Big heading')->rows(3)
                            ->placeholder("Born from\ncharcoal\n& fire.")
                            ->helperText('Each line shows as a separate line. The 2nd line is gold.'),
                        Textarea::make('about_text')->label('About text')->rows(6),
                    ]),

                Section::make('Mission & vision')
                    ->description('Shows as two cards under the about text. Leave empty to hide.')
                    ->columns(2)
                    ->schema([
                        Textarea::make('mission')->label('🎯 Our mission')->rows(4)
                            ->placeholder('e.g. To serve honest, fire-grilled food that brings people together.'),
                        Textarea::make('vision')->label('🔭 Our vision')->rows(4)
                            ->placeholder("e.g. To become Mymensingh's favourite grill destination."),
                    ]),

                Section::make('Photo')
                    ->schema([
                        $this->imageField('about_image', 'About photo'),
                    ]),
            ]);
    }
}
