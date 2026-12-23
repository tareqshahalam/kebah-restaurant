<?php

namespace App\Filament\Resources\GalleryImageResource\Pages;

use App\Filament\Resources\GalleryImageResource;
use App\Models\GalleryImage;
use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;

class ManageGalleryImages extends ManageRecords
{
    protected static string $resource = GalleryImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('pageText')
                ->label('Edit page text')
                ->icon('heroicon-o-pencil-square')
                ->color('gray')
                ->modalHeading('Gallery page text')
                ->modalDescription('The heading and text at the top of the gallery page.')
                ->fillForm(fn () => [
                    'gallery_kicker' => Setting::get('gallery_kicker'),
                    'gallery_title' => str_replace('|', "\n", (string) Setting::get('gallery_title')),
                    'gallery_subtitle' => Setting::get('gallery_subtitle'),
                ])
                ->schema([
                    TextInput::make('gallery_kicker')
                        ->label('Small text above the heading')
                        ->placeholder('Our gallery')
                        ->maxLength(40),
                    Textarea::make('gallery_title')
                        ->label('Big heading')
                        ->rows(3)
                        ->placeholder("Moments at\nKebah")
                        ->helperText('Each line shows as a separate big line. The 2nd line is orange.'),
                    Textarea::make('gallery_subtitle')
                        ->label('Short description (optional)')
                        ->rows(2)
                        ->placeholder('Meet our team, our guests and the grill that started it all.'),
                ])
                ->action(function (array $data) {
                    $data['gallery_title'] = implode('|', array_filter(array_map('trim',
                        preg_split('/\r?\n/', (string) ($data['gallery_title'] ?? '')))));
                    foreach ($data as $key => $value) {
                        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
                    }
                    Notification::make()->success()->title('Gallery text saved! ✨')->send();
                }),
            CreateAction::make()
                ->label('Upload photos')
                ->icon('heroicon-o-arrow-up-tray')
                ->modalHeading('Upload photos')
                ->modalWidth('4xl')
                ->createAnother(false)
                ->schema([
                    Repeater::make('photos')
                        ->hiddenLabel()
                        ->schema([
                            FileUpload::make('image')
                                ->label('Photo')
                                ->disk('site')
                                ->directory('images/gallery')
                                ->image()
                                ->imageEditor()
                                ->maxSize(15360)
                                ->required(),
                            TextInput::make('caption')
                                ->label('Caption (optional)')
                                ->placeholder('e.g. Our charcoal grill')
                                ->maxLength(100),
                        ])
                        ->defaultItems(1)
                        ->minItems(1)
                        ->maxItems(20)
                        ->grid(['default' => 1, 'md' => 2])
                        ->addActionLabel('+ Add another photo'),
                ])
                ->using(function (array $data) {
                    $sort = (int) GalleryImage::max('sort');
                    $last = null;
                    foreach ($data['photos'] as $photo) {
                        if (empty($photo['image'])) {
                            continue;
                        }
                        $last = GalleryImage::create([
                            'image' => $photo['image'],
                            'caption' => $photo['caption'] ?? null,
                            'sort' => ++$sort,
                        ]);
                    }

                    return $last;
                })
                ->successNotificationTitle('Photos uploaded! 📸'),
        ];
    }
}
