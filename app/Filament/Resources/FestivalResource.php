<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FestivalResource\Pages\ManageFestivals;
use App\Models\Festival;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class FestivalResource extends Resource
{
    protected static ?string $model = Festival::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGift;
    protected static string|UnitEnum|null $navigationGroup = 'Offers & wishes';
    protected static ?string $navigationLabel = 'Offers & wishes';
    protected static ?string $modelLabel = 'offer / wish';
    protected static ?string $pluralModelLabel = 'offers & wishes';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Wish')
                ->description('What customers see at the top of the offer section.')
                ->columns(2)
                ->schema([
                    TextInput::make('title')->label('Title')->required()->maxLength(60)
                        ->placeholder('e.g. Eid Mubarak, Shuvo Noboborsho, Happy New Year'),
                    TextInput::make('badge_text')->label('Sticker text on food cards')->required()->maxLength(20)
                        ->default('OFFER')->placeholder('e.g. EID OFFER'),
                    Textarea::make('greeting')->label('Wish message')->rows(2)->columnSpanFull()
                        ->placeholder('e.g. Wishing you and your family a joyful Eid!'),
                    FileUpload::make('banner')
                        ->label('Banner photo (optional)')
                        ->disk('site')
                        ->directory('images/offers')
                        ->image()
                        ->imageEditor()
                        ->maxSize(15360)
                        ->columnSpanFull(),
                ]),

            Section::make('When')
                ->description('It shows and hides automatically on these dates.')
                ->columns(2)
                ->schema([
                    DateTimePicker::make('starts_at')->label('Start')->native(false)->seconds(false)->required()->default(now()),
                    DateTimePicker::make('ends_at')->label('End')->native(false)->seconds(false)->required()->default(now()->addDays(7)),
                    Toggle::make('is_active')->label('Turned on')->default(true),
                ]),

            Section::make('Discount (optional)')
                ->description('Leave the food list empty for a wish without a discount.')
                ->columns(2)
                ->schema([
                    Select::make('items')
                        ->label('Food items on offer')
                        ->relationship('items', 'name')
                        ->multiple()
                        ->preload()
                        ->searchable()
                        ->columnSpanFull(),
                    Radio::make('discount_type')
                        ->label('Discount type')
                        ->options([
                            'percent' => '% off (e.g. 15% off)',
                            'fixed' => 'New fixed price (e.g. ৳199)',
                        ])
                        ->default('percent'),
                    TextInput::make('discount_value')
                        ->label('Discount amount')
                        ->numeric()
                        ->minValue(0)
                        ->default(0)
                        ->helperText('For % off write 15. For a fixed price write 199.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('starts_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Offer / wish')->weight('bold')->searchable()
                    ->description(fn (Festival $r) => $r->badge_text),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(fn (Festival $r) => $r->statusLabel())
                    ->color(fn (string $state) => match ($state) {
                        'Running now' => 'success',
                        'Scheduled' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('starts_at')->label('Start')->dateTime('d M Y, h:i A'),
                TextColumn::make('ends_at')->label('End')->dateTime('d M Y, h:i A'),
                TextColumn::make('items_count')->label('Foods')->counts('items')->badge(),
                ToggleColumn::make('is_active')->label('On'),
            ])
            ->recordActions([
                EditAction::make()->after(fn (Festival $record) => $record->syncDiscounts()),
                DeleteAction::make(),
            ])
            ->emptyStateHeading('No offers or wishes yet')
            ->emptyStateDescription('Add one for Eid, Pohela Boishakh, New Year or any special day.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageFestivals::route('/'),
        ];
    }
}
