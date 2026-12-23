<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Services\ImageService;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

abstract class SettingsPage extends Page
{
    protected string $view = 'filament.pages.site-settings';

    // One line in these fields = one line on the site
    protected const MULTILINE = ['hero_title', 'address', 'about_title'];

    // এই ঘরগুলো তালিকা, JSON হিসেবে সেভ হবে
    protected const JSON = ['music_playlist'];

    // Generate smaller copies of these sizes when a new image is uploaded
    protected const IMAGES = [
        'hero_image' => [768, 1280, 1920],
        'about_image' => [768, 1280],
    ];

    public ?array $data = [];

    public function mount(): void
    {
        $values = Setting::pluck('value', 'key')->all();
        foreach (self::MULTILINE as $key) {
            if (isset($values[$key])) {
                $values[$key] = str_replace('|', "\n", $values[$key]);
            }
        }
        foreach (self::JSON as $key) {
            $values[$key] = json_decode($values[$key] ?? '[]', true) ?: [];
        }
        $this->form->fill($values);
    }

    protected function imageField(string $name, string $label): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->disk('site')
            ->directory('images/uploads')
            ->image()
            ->imageEditor()
            ->maxSize(15360)
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->helperText('JPG, PNG or WebP. Any size is fine, it will be optimized automatically.')
            ->columnSpanFull();
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $old = Setting::pluck('value', 'key')->all();

        foreach ($state as $key => $value) {
            if (in_array($key, self::MULTILINE)) {
                $lines = array_filter(array_map('trim', preg_split('/\r?\n/', (string) $value)));
                $value = implode('|', $lines);
            }
            if (in_array($key, self::JSON)) {
                $value = json_encode(array_values((array) $value));
            }
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        foreach (self::IMAGES as $key => $widths) {
            if (! empty($state[$key]) && ($old[$key] ?? null) !== $state[$key]) {
                ImageService::variants($state[$key], $widths);
            }
        }

        // music বদলালে বা মুছলে পুরনো ফাইল সার্ভার থেকে মুছে ফেলা
        if (array_key_exists('music_file', $state)
            && ! empty($old['music_file'])
            && $old['music_file'] !== $state['music_file']) {
            File::delete(public_path($old['music_file']));
        }

        // তালিকা থেকে মুছে ফেলা গানের ফাইল সার্ভার থেকে মুছে ফেলা
        if (array_key_exists('music_playlist', $state)) {
            $oldFiles = collect(json_decode($old['music_playlist'] ?? '[]', true) ?: [])->pluck('file');
            $newFiles = collect($state['music_playlist'] ?? [])->pluck('file');
            foreach ($oldFiles->diff($newFiles)->filter() as $file) {
                File::delete(public_path($file));
            }
        }

        Cache::forget('ai_context');

        Notification::make()
            ->success()
            ->title('Saved! 🎉')
            ->body('Your website is updated.')
            ->send();
    }
}
