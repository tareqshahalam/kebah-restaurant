<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Festival;
use App\Models\MenuItem;
use App\Models\OnlineService;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KebahSeeder extends Seeder
{
    public function run(): void
    {
        // [name, price, portion, image file, show on homepage?]
        $menu = [
            'Meat Heaven' => [
                ['Imperial Chicken Boti Kebab', 209, null, 'chicken-boti-kebab', false],
                ['Silken Malai Kebab', 219, null, 'malai-kebab', true],
                ['Flame Kissed Signature Chicken BBQ', 219, null, 'chicken-bbq', false],
                ['Nababi Chicken Tandoori', 219, null, 'chicken-tandoori', true],
                ['Emerald Garden Chicken Hariyali Kebab', 219, null, 'hariyali-kebab', false],
                ['Sultan Suleiman Malay Tandoori', 249, null, 'malay-tandoori', false],
                ['Zafrani Chicken Reshmi Kebab', 249, null, 'reshmi-kebab', false],
                ["Emperor's Chili Chicken Chap", 259, null, 'chili-chicken-chap', false],
                ['Lal Badshah Chicken Drumstick', 269, '5 pcs', 'chicken-drumstick', false],
                ['Shahi Chicken Borhani Kebab', 289, null, 'borhani-kebab', false],
                ['Persian Chicken Cheese Kebab', 299, null, 'cheese-kebab', false],
                ['Heritage Beef Seekh Kebab', 339, null, 'beef-seekh-kebab', true],
                ['Smoky Anatolian Beef Adana Kebab', 389, null, 'adana-kebab', true],
                ['Kebah Signature Murgh Makhanwala', 399, null, 'murgh-makhanwala', true],
                ['Charcoal Kissed Whole Chicken BBQ', 729, null, 'whole-chicken-bbq', true],
            ],
            'Kebah Specials' => [
                ['Kebah Special Mutton Kaliza Bhuna', 239, null, 'mutton-kaliza-bhuna', false],
                ['Delicacy Spiced Beef Bhuna', 349, null, 'beef-bhuna', false],
            ],
            'Tandoor & Bread' => [
                ['Shahi Bengali Luchi', 19, null, 'luchi', false],
                ['Royal Bengali Paratha', 49, null, 'paratha', false],
            ],
            'Classy Sea Fish' => [
                ['Tilapia BBQ', 299, null, 'tilapia-bbq', false],
                ['Pomfret BBQ', 189, 'per 100g', 'pomfret-bbq', false],
                ['Red Snapper BBQ', 249, 'per 100g', 'red-snapper-bbq', false],
                ['Tuna Fish BBQ', 149, 'per 100g', 'tuna-bbq', false],
                ['Narkeli Fish', 249, 'per pc', 'narkeli-fish', false],
                ['Garlic Butter Prawn', 449, '5 pcs', 'garlic-butter-prawn', true],
                ['Crab BBQ', 499, 'per pc', 'crab-bbq', true],
                ['Octopus BBQ', 120, 'per 100g', 'octopus-bbq', false],
            ],
            'Sea Food' => [
                ['Calamari Fry', 399, '12 pcs', 'calamari-fry', false],
                ['Loitta Fry', 279, '12 pcs', 'loitta-fry', false],
                ['Crab Curry', 699, '1:2', 'crab-curry', false],
                ['Sea Food Boiled', 789, '1:2', 'seafood-boiled', false],
            ],
            'Add On' => [
                ['Delicious Mayonnaise', 29, null, 'sauces', false],
                ['Khatta Mitha Tamarind Chutney', 29, null, 'sauces', false],
                ['Tomato Sauce', 29, null, 'sauces', false],
                ['Extra Chili', 29, null, 'sauces', false],
                ['Extra Cheese', 69, null, 'sauces', false],
                ['Extraordinary Salad', 69, null, 'salad', false],
            ],
        ];

        $catSort = 0;
        foreach ($menu as $catName => $items) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($catName)],
                ['name' => $catName, 'sort' => $catSort++, 'is_active' => true]
            );

            foreach ($items as $i => [$name, $price, $portion, $file, $featured]) {
                MenuItem::updateOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'price' => $price,
                        'portion' => $portion,
                        'image' => $this->image($file),
                        'is_featured' => $featured,
                        'is_active' => true,
                        'sort' => $i,
                    ]
                );
            }
        }

        // Site settings (can be changed later from admin)
        $settings = [
            'site_name' => 'Kebah',
            'tagline' => 'Flame kissed. Charcoal grilled.',
            'hero_title' => 'KEBABS THAT BRING THE HEAT.',
            'hero_button' => 'SEE THE MENU',
            'marquee_text' => 'FLAME KISSED • CHARCOAL GRILLED • KEBAH •',
            'phone' => '',
            'whatsapp' => '',
            'email' => '',
            'address' => '',
            'map_url' => '',
            'opening_hours' => 'Every day: 12:00 PM - 11:00 PM',
            'intro_style' => 'drop',      // drop, wall, zoom, none
        ];
        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        // Foodpanda and Foodi (visible on site once URL is added and enabled)
        OnlineService::firstOrCreate(['name' => 'foodpanda'], ['color' => '#D70F64', 'sort' => 0]);
        OnlineService::firstOrCreate(['name' => 'Foodi'], ['color' => '#F26B1D', 'sort' => 1]);

        // Sample Eid offer (disabled by default, example only)
        $eid = Festival::firstOrCreate(
            ['slug' => 'eid-mubarak'],
            [
                'title' => 'Eid Mubarak',
                'badge_text' => 'EID OFFER',
                'greeting' => 'Wishing you and your family a joyful Eid!',
                'starts_at' => now(),
                'ends_at' => now()->addDays(7),
                'is_active' => false,
            ]
        );
        $eid->items()->syncWithoutDetaching(
            MenuItem::where('is_featured', true)->pluck('id')
                ->mapWithKeys(fn ($id) => [$id => ['discount_type' => 'percent', 'discount_value' => 15]])
                ->all()
        );
    }

    // Return image path if it exists in public folder, otherwise null
    private function image(string $file): ?string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $path = "images/food/{$file}.{$ext}";
            if (file_exists(public_path($path))) {
                return $path;
            }
        }

        return null;
    }
}
