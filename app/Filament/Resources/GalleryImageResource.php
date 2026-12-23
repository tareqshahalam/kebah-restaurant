<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryImageResource\Pages\ManageGalleryImages;
use App\Models\GalleryImage;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class GalleryImageResource extends Resource
{
    protected static ?string $model = GalleryImage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;
    protected static string|UnitEnum|null $navigationGroup = 'Website';
    protected static ?string $navigationLabel = 'Gallery';
    protected static ?string $modelLabel = 'photo';
    protected static ?string $pluralModelLabel = 'gallery';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('image')
                ->label('Photo')
                ->disk('site')
                ->directory('images/gallery')
                ->image()
                ->imageEditor()
                ->maxSize(15360)
                ->required(),
            TextInput::make('caption')->label('Caption (optional)')->maxLength(100),
            Toggle::make('is_active')->label('Show on website')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->contentGrid(['default' => 2, 'md' => 3, 'xl' => 4])
            ->columns([
                Stack::make([
                    ImageColumn::make('image')
                        ->disk('site')
                        ->imageHeight(170)
                        ->imageWidth('100%')
                        ->extraImgAttributes(['class' => 'w-full object-cover rounded-xl']),
                    TextColumn::make('caption')->placeholder('No caption')->color('gray')->limit(40),
                    ToggleColumn::make('is_active')->label('Show'),
                ])->space(2),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->paginated([12, 24, 48])
            ->emptyStateHeading('No photos yet')
            ->emptyStateDescription('Tap "Upload photos" to add pictures of your food and restaurant.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageGalleryImages::route('/'),
        ];
    }
}
