<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MarqueeMessageResource\Pages\ManageMarqueeMessages;
use App\Models\MarqueeMessage;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class MarqueeMessageResource extends Resource
{
    protected static ?string $model = MarqueeMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;
    protected static string|UnitEnum|null $navigationGroup = 'Website';
    protected static ?string $navigationLabel = 'Scrolling messages';
    protected static ?string $modelLabel = 'scrolling message';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('text')
                    ->label('Message')
                    ->placeholder('e.g. EID MUBARAK 🌙')
                    ->required()
                    ->maxLength(80)
                    ->columnSpanFull()
                    ->helperText('Shows in the red strip at the top of the website.'),
                DateTimePicker::make('starts_at')
                    ->label('Show from')
                    ->native(false)
                    ->seconds(false)
                    ->helperText('Leave empty to start right now.'),
                DateTimePicker::make('ends_at')
                    ->label('Show until')
                    ->native(false)
                    ->seconds(false)
                    ->helperText('Leave empty to keep showing.'),
                Toggle::make('is_active')
                    ->label('Turned on')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('text')->label('Message')->weight('bold')->wrap()->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(fn (MarqueeMessage $record) => $record->statusLabel())
                    ->color(fn (string $state) => match ($state) {
                        'Showing now' => 'success',
                        'Scheduled' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('starts_at')->label('From')->dateTime('d M Y, h:i A')->placeholder('Now'),
                TextColumn::make('ends_at')->label('Until')->dateTime('d M Y, h:i A')->placeholder('No end'),
                ToggleColumn::make('is_active')->label('On'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->emptyStateHeading('No special messages yet')
            ->emptyStateDescription('Add messages like "Eid Mubarak" or "Shuvo Noboborsho". The default strip text always shows too.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageMarqueeMessages::route('/'),
        ];
    }
}
