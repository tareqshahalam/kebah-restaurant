<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuDescriptionSeeder extends Seeder
{
    public function run(): void
    {
        $descriptions = [
            // Meat Heaven
            'imperial-chicken-boti-kebab' => 'Tender boneless chicken cubes marinated in yogurt and house spices, chargrilled on skewers until smoky and juicy.',
            'silken-malai-kebab' => 'Melt-in-the-mouth chicken marinated in fresh cream, cheese and mild spices, grilled to a soft golden finish.',
            'flame-kissed-signature-chicken-bbq' => 'Our signature BBQ chicken, slow-marinated in a secret spice blend and kissed by open flames for a deep smoky flavour.',
            'nababi-chicken-tandoori' => 'Classic tandoori chicken with a royal twist: marinated overnight in yogurt, red chilli and aromatic spices, then fire-roasted.',
            'emerald-garden-chicken-hariyali-kebab' => 'Juicy chicken coated in a vibrant green marinade of mint, coriander and green chilli, grilled to fresh, herby perfection.',
            'sultan-suleiman-malay-tandoori' => 'Creamy, mildly spiced tandoori chicken inspired by royal kitchens, finished with a rich buttery glaze.',
            'zafrani-chicken-reshmi-kebab' => 'Silky-smooth chicken kebab infused with saffron and cream, grilled gently for a delicate, fragrant bite.',
            'emperors-chili-chicken-chap' => 'Flattened chicken marinated in fiery chilli and bold spices, grilled crisp outside and juicy inside. For heat lovers.',
            'lal-badshah-chicken-drumstick' => 'Five juicy chicken drumsticks in a bold red marinade, chargrilled until sticky, smoky and full of flavour.',
            'shahi-chicken-borhani-kebab' => 'Chicken marinated in a tangy borhani-style blend of yogurt, mint and spices, grilled for a refreshing, zesty kick.',
            'persian-chicken-cheese-kebab' => 'Persian-style chicken kebab loaded with melted cheese, grilled until golden and irresistibly gooey.',
            'heritage-beef-seekh-kebab' => 'Hand-minced beef blended with onion, herbs and heritage spices, shaped on skewers and grilled over charcoal.',
            'smoky-anatolian-beef-adana-kebab' => 'Turkish-style minced beef kebab with red pepper and smoky spices, grilled long and juicy over live fire.',
            'kebah-signature-murgh-makhanwala' => 'Our signature butter chicken: grilled chicken simmered in a velvety tomato, butter and cream gravy.',
            'charcoal-kissed-whole-chicken-bbq' => 'A whole chicken marinated in our house BBQ spices and slow-roasted over charcoal. Perfect for sharing.',

            // Kebah Specials
            'kebah-special-mutton-kaliza-bhuna' => 'Tender mutton liver slow-cooked bhuna style with onion, garlic and roasted spices until rich and dry-coated.',
            'delicacy-spiced-beef-bhuna' => 'Beef pieces slow-cooked in a thick, spicy bhuna masala until meltingly tender. Best with paratha or luchi.',

            // Tandoor & Bread
            'shahi-bengali-luchi' => 'Soft, puffy deep-fried Bengali luchi, the perfect partner for bhuna and curries.',
            'royal-bengali-paratha' => 'Flaky, layered paratha cooked golden on the griddle. Great with kebabs and bhuna.',

            // Classy Sea Fish
            'tilapia-bbq' => 'Whole tilapia marinated in lemon, garlic and spices, grilled over charcoal until crisp-skinned and flaky.',
            'pomfret-bbq' => 'Fresh pomfret rubbed with our house masala and grilled to a smoky, tender finish. Priced per 100g.',
            'red-snapper-bbq' => 'Red snapper marinated in zesty spices and chargrilled for a juicy, smoky sea flavour. Priced per 100g.',
            'tuna-fish-bbq' => 'Meaty tuna steaks seasoned with herbs and spices, seared over high heat. Priced per 100g.',
            'narkeli-fish' => 'Fish cooked with fresh coconut and gentle spices for a creamy, mildly sweet coastal flavour. Priced per piece.',
            'garlic-butter-prawn' => 'Five plump prawns tossed in sizzling garlic butter with herbs and a hint of chilli.',
            'crab-bbq' => 'Whole crab coated in our spicy BBQ masala and grilled over fire. Messy, smoky and worth it. Priced per piece.',
            'octopus-bbq' => 'Tender octopus marinated in herbs and spices, grilled for a lightly charred, smoky bite. Priced per 100g.',

            // Sea Food
            'calamari-fry' => 'Twelve pieces of crispy golden calamari rings, lightly seasoned and fried to a perfect crunch.',
            'loitta-fry' => 'Twelve pieces of crispy fried loitta (Bombay duck), a coastal favourite with a light spicy coating.',
            'crab-curry' => 'Crab simmered in a rich, spicy curry with onion, tomato and aromatic spices.',
            'sea-food-boiled' => 'A generous seafood boil packed with mixed seafood, cooked in a flavourful spiced broth.',

            // Add On
            'delicious-mayonnaise' => 'Creamy house mayonnaise, perfect for dipping kebabs and fries.',
            'khatta-mitha-tamarind-chutney' => 'Sweet and tangy tamarind chutney that brings out the best in every grilled bite.',
            'tomato-sauce' => 'Classic tomato sauce on the side.',
            'extra-chili' => 'Add an extra kick of heat to any dish.',
            'extra-cheese' => 'Add a generous layer of melted cheese.',
            'extraordinary-salad' => 'Fresh, crunchy seasonal salad with a light dressing to balance the grill.',
        ];

        foreach ($descriptions as $slug => $text) {
            MenuItem::where('slug', $slug)->update(['description' => $text]);
        }
    }
}
