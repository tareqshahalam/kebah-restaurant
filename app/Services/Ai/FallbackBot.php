<?php

namespace App\Services\Ai;

use App\Models\Festival;
use App\Models\MenuItem;
use App\Models\OnlineService;
use App\Models\Setting;
use Illuminate\Support\Collection;

class FallbackBot
{
    // Generic words ignored when matching dish names
    private const GENERIC = [
        'chicken', 'beef', 'mutton', 'fish', 'kebab', 'kabab', 'kebah', 'bbq', 'fry', 'special',
        'signature', 'the', 'and', 'price', 'dam', 'daam', 'koto', 'ache', 'ase', 'ki', 'kি',
        'what', 'how', 'much', 'with', 'for', 'per', 'pcs', 'please', 'plz', 'offer', 'menu',
    ];

    public function answer(string $message): string
    {
        $m = mb_strtolower($message);

        $items = MenuItem::active()
            ->whereHas('category', fn ($c) => $c->where('is_active', true))
            ->with(['category', 'festivals'])
            ->get();

        // 1. Price lookup when a specific dish is mentioned
        $found = $this->matchItems($m, $items);
        if ($found->isNotEmpty()) {
            $list = $found->map(fn ($i) => '• ' . $i->name . ($i->portion ? " ({$i->portion})" : '') . ': ' . $this->price($i))->implode("\n");
            return "Here you go 🍢\n{$list}" . $this->orderLine();
        }

        if ($this->has($m, ['offer', 'discount', 'eid', 'deal', 'chhar', 'ছাড়', 'অফার', 'ঈদ'])) {
            return $this->offers();
        }
        if ($this->has($m, ['where', 'location', 'address', 'direction', 'map', 'kothay', 'kothai', 'thikana', 'কোথায়', 'ঠিকানা', 'লোকেশন'])) {
            return $this->location();
        }
        if ($this->has($m, ['open', 'close', 'time', 'hour', 'khola', 'kokhon', 'koyta', 'খোলা', 'বন্ধ', 'কখন', 'সময়'])) {
            return 'We are open: ' . (Setting::get('opening_hours') ?: 'please contact us for today\'s hours') . ' 🕒';
        }
        if ($this->has($m, ['order', 'foodpanda', 'foodi', 'delivery', 'অর্ডার', 'ডেলিভারি'])) {
            return $this->ordering();
        }
        if ($this->has($m, ['phone', 'call', 'number', 'whatsapp', 'contact', 'ফোন', 'নাম্বার', 'যোগাযোগ'])) {
            return $this->contact();
        }
        if ($this->has($m, ['popular', 'best', 'recommend', 'suggest', 'signature', 'valo', 'bhalo', 'ki khabo', 'ভালো', 'কি খাব'])) {
            return $this->popular($items);
        }
        if ($this->has($m, ['menu', 'item', 'food', 'khabar', 'price', 'dam', 'daam', 'খাবার', 'মেনু', 'দাম'])) {
            return $this->menuSummary($items);
        }
        if ($this->has($m, ['hi', 'hello', 'hey', 'salam', 'assalam', 'হাই', 'হ্যালো', 'সালাম'])) {
            return "Hey there! 👋 I'm Kebah AI. Ask me about our menu, prices, offers, location or how to order.";
        }
        if ($this->has($m, ['thank', 'dhonnobad', 'ধন্যবাদ'])) {
            return 'Anytime! 🔥 Come hungry, leave happy.';
        }

        return "I'm in quick mode right now 😅 I can still help with our menu, prices, offers, location, opening hours and ordering. Try “seekh kebab price” or “any offer?”";
    }

    // Match word prefix (so "hi" inside "chicken" won't trigger)
    private function has(string $text, array $words): bool
    {
        $alt = implode('|', array_map(fn ($w) => preg_quote($w, '/'), $words));

        return (bool) preg_match('/(?<![\p{L}\p{M}])(?:' . $alt . ')/iu', $text);
    }

    private function matchItems(string $m, Collection $items): Collection
    {
        $tokens = collect(preg_split('/[^\p{L}\p{N}]+/u', $m))
            ->filter(fn ($t) => mb_strlen($t) >= 3 && ! in_array($t, self::GENERIC))
            ->values();
        if ($tokens->isEmpty()) {
            return collect();
        }

        $scored = $items->map(function ($item) use ($tokens) {
            $words = preg_split('/\s+/', mb_strtolower($item->name . ' ' . $item->category?->name));
            $score = $tokens->filter(fn ($t) => collect($words)->contains(fn ($w) => str_starts_with($w, $t)))->count();
            return ['item' => $item, 'score' => $score];
        })->filter(fn ($r) => $r['score'] > 0);

        if ($scored->isEmpty()) {
            return collect();
        }

        $best = $scored->max('score');

        return $scored->where('score', $best)->take(6)->pluck('item');
    }

    private function price(MenuItem $i): string
    {
        $final = $i->finalPrice();

        return $final < $i->price
            ? "Tk {$final} (was Tk {$i->price}, {$i->currentOffer()->title} offer 🎉)"
            : "Tk {$i->price}";
    }

    private function orderLine(): string
    {
        $names = OnlineService::visible()->pluck('name');

        return $names->isNotEmpty()
            ? "\nYou can order on " . $names->implode(' or ') . ' using the buttons under each item 🛵'
            : '';
    }

    private function offers(): string
    {
        $festivals = Festival::running()
            ->with(['items' => fn ($q) => $q->where('is_active', true), 'items.festivals'])
            ->get();

        if ($festivals->isEmpty()) {
            return 'No special offers running right now, but our regular prices are pretty sweet 😉';
        }

        $out = [];
        foreach ($festivals as $f) {
            $out[] = "🎉 {$f->title}: ends " . $f->ends_at->format('d M, h:i A');
            foreach ($f->items->take(5) as $i) {
                $out[] = "• {$i->name}: " . $this->price($i);
            }
        }

        return implode("\n", $out) . $this->orderLine();
    }

    private function location(): string
    {
        $address = str_replace('|', ', ', (string) Setting::get('address'));

        return $address
            ? "📍 We're at {$address}. Tap the 🌍 button in the footer for directions!"
            : 'Our address will be added soon. Please contact us for directions.';
    }

    private function ordering(): string
    {
        $names = OnlineService::visible()->pluck('name');

        return $names->isNotEmpty()
            ? 'Yes! You can order on ' . $names->implode(' or ') . '. Just tap the buttons under any food item 🛵'
            : 'Online ordering is not available right now. ' . $this->contact();
    }

    private function contact(): string
    {
        $parts = array_filter([
            Setting::get('phone') ? '📞 ' . Setting::get('phone') : null,
            Setting::get('whatsapp') ? '💬 WhatsApp: ' . Setting::get('whatsapp') : null,
        ]);

        return $parts ? 'You can reach us at ' . implode(' | ', $parts) : 'Contact details are coming soon. Meanwhile, come visit us! ' . $this->location();
    }

    private function popular(Collection $items): string
    {
        $list = $items->where('is_featured', true)->take(6);
        if ($list->isEmpty()) {
            $list = $items->take(6);
        }

        return "Our crowd favourites 🔥\n" . $list->map(fn ($i) => "• {$i->name}: " . $this->price($i))->implode("\n");
    }

    private function menuSummary(Collection $items): string
    {
        $lines = $items->groupBy(fn ($i) => $i->category->name)->map(function ($group, $cat) {
            return "• {$cat}: {$group->count()} items, Tk {$group->min('price')} to Tk {$group->max('price')}";
        });

        return "Here's our menu at a glance 🍽️\n" . $lines->implode("\n") . "\nAsk me about any dish for its price!";
    }
}
