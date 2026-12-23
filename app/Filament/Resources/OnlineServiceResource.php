<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OnlineServiceResource\Pages\ManageOnlineServices;
use App\Models\OnlineService;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class OnlineServiceResource extends Resource
{
    protected static ?string $model = OnlineService::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;
    protected static string|UnitEnum|null $navigationGroup = 'Website';
    protected static ?string $navigationLabel = 'Online services';
    protected static ?string $modelLabel = 'online service';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->label('Name')->required()->maxLength(30)->placeholder('foodpanda'),
                ColorPicker::make('color')->label('Button colour')->required(),
                TextInput::make('url')
                    ->label('Your restaurant link')
                    ->url()
                    ->columnSpanFull()
                    ->helperText('Open your restaurant in the app or website → Share → Copy link.'),
                FileUpload::make('logo')
                    ->label('Logo')
                    ->disk('site')
                    ->directory('images/services')
                    ->image()
                    ->maxSize(2048)
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Show on website')
                    ->helperText('Needs a link to show.')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                ImageColumn::make('logo')->label('')->disk('site')->imageHeight(28),
                TextColumn::make('name')->label('Name')->weight('bold'),
                ColorColumn::make('color')->label('Colour'),
                TextColumn::make('url')
                    ->label('Link')
                    ->limit(35)
                    ->placeholder('No link yet')
                    ->url(fn (OnlineService $record) => $record->url, shouldOpenInNewTab: true),
                ToggleColumn::make('is_active')->label('On'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageOnlineServices::route('/'),
        ];
    }
}
