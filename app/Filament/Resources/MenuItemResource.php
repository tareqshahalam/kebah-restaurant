<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuItemResource\Pages\ManageMenuItems;
use App\Models\MenuItem;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class MenuItemResource extends Resource
{
    protected static ?string $model = MenuItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFire;
    protected static string|UnitEnum|null $navigationGroup = 'Menu';
    protected static ?string $navigationLabel = 'Food items';
    protected static ?string $modelLabel = 'food item';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->label('Food name')->required()->maxLength(80)->columnSpanFull(),
                Select::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->required()
                    ->preload()
                    ->searchable(),
                TextInput::make('price')
                    ->label('Price')
                    ->numeric()
                    ->minValue(0)
                    ->prefix('৳')
                    ->required(),
                TextInput::make('portion')
                    ->label('Portion (optional)')
                    ->placeholder('e.g. 5 pcs, per 100g, 1:2')
                    ->maxLength(30),
                Toggle::make('is_featured')
                    ->label('Popular (show in Signature slider)')
                    ->inline(false),
                Textarea::make('description')
                    ->label('Description')
                    ->rows(3)
                    ->helperText('Shows when a customer opens the food details.')
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->label('Photo')
                    ->disk('site')
                    ->directory('images/food')
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatios(['1:1', '4:5', '4:3'])
                    ->maxSize(15360)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->helperText('Square photos look best. It will be optimized automatically.')
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Show on website')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                ImageColumn::make('image')->label('')->disk('site')->square()->imageHeight(52),
                TextColumn::make('name')
                    ->label('Food')
                    ->weight('bold')
                    ->searchable()
                    ->description(fn (MenuItem $r) => $r->portion),
                TextColumn::make('category.name')->label('Category')->badge()->color('warning')->toggleable(),
                TextInputColumn::make('price')
                    ->label('Price (৳)')
                    ->type('number')
                    ->rules(['required', 'integer', 'min:0'])
                    ->width('110px'),
                ToggleColumn::make('is_featured')->label('Popular'),
                ToggleColumn::make('is_active')->label('Show'),
            ])
            ->filters([
                SelectFilter::make('category_id')->label('Category')->relationship('category', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->emptyStateHeading('No food items yet');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageMenuItems::route('/'),
        ];
    }
}
