# 🔥 Kebah: Restaurant Website

Marketing website and admin panel for **Kebah by Lakeside Junction**, a charcoal grill, BBQ and seafood restaurant in Mymensingh, Bangladesh.

> This is a marketing site. There is no cart, checkout or payment.
> Customers order through Foodpanda and Foodi links.

---

## ✨ Features

### Website
- 🎬 Intro animation (logo + flame-shard reveal, plays once per visit)
- 🔥 Hero, scrolling red strip, Signature slider and full menu
- 🍢 Clickable food cards with details (bottom sheet on mobile, modal on desktop)
- 🎉 Festival offers that turn on/off by date, with discounted prices and badges
- 🔍 Live search with typo tolerance and suggested items when nothing matches
- 🤖 Kebah AI chat with fallback: Groq → Gemini → Quick mode (rule-based)
- 🛵 Foodpanda and Foodi order buttons
- 🖼️ Separate gallery page with page transitions, fullscreen lightbox and swipe
- 🎵 Background music playlist with shuffle (home page only)
- 📱 Mobile-first; motion automatically lightens on low-end devices

### Admin panel (`/admin`)
- 🍢 **Food items**: name, price (inline editable), photo, description, portion, popular, visibility
- 📂 **Categories**
- 🎉 **Offers & wishes**: Eid, Pohela Boishakh, New Year etc. with dates and discounts
- ⚙️ **Site settings**: name, hero, address, phone, WhatsApp, map, music
- ❤️ **About us**: heading, story, mission & vision, photo
- 🖼️ **Gallery**: multi-photo upload with captions, drag to reorder
- 📣 **Scrolling messages**: scheduled messages in the red strip
- 🛵 **Online services**: Foodpanda / Foodi links, logos and colours
- 🔐 Profile, email and password change, authenticator app (2FA)
- 🖼️ Every uploaded image is converted to optimized WebP sizes automatically

---

## 🧰 Tech stack

| Part | Tool |
|---|---|
| Backend | Laravel 13, PHP 8.3 |
| Database | MySQL 8 |
| Admin | Filament 5 |
| Frontend | Blade, Tailwind CSS 4, Vite, vanilla JS |
| Motion | CSS, Web Animations API, Lenis (desktop only) |
| Images | Intervention Image (WebP) |
| AI | Groq API, Gemini API (OpenAI-compatible endpoints) |

---

## 💻 Local setup (Windows)

### Requirements
- [Laragon](https://laragon.org/) (PHP 8.3+, MySQL 8, Composer)
- [Node.js](https://nodejs.org/) LTS
- Git

Required PHP extensions: `intl`, `zip`, `gd`, `fileinfo`, `pdo_mysql`, `exif`

### Steps
```bash
# 1. Clone
git clone https://github.com/YOUR-USERNAME/kebah.git
cd kebah

# 2. Install packages
composer install
npm install

# 3. Environment file
copy .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
APP_NAME=Kebah
APP_TIMEZONE=Asia/Dhaka

DB_CONNECTION=mysql
DB_DATABASE=kebah
DB_USERNAME=root
DB_PASSWORD=

GROQ_API_KEY=your_key
GEMINI_API_KEY=your_key
```

```bash
# 4. Database (MySQL must be running in Laragon)
mysql -u root -e "CREATE DATABASE kebah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate
php artisan db:seed --class=KebahSeeder
php artisan db:seed --class=MenuDescriptionSeeder

# 5. Generate optimized image sizes
php artisan kebah:images

# 6. Create an admin account
php artisan make:filament-user
```

### Run (keep both terminals open)
```bash
# Terminal 1
npm run dev

# Terminal 2
php artisan serve
```
- Website: http://127.0.0.1:8000
- Admin: http://127.0.0.1:8000/admin

To test on a phone (same Wi-Fi): `php artisan serve --host=0.0.0.0`, then open `http://YOUR-PC-IP:8000`.

---

## 🔑 AI API keys (both free)

| Service | Get a key | `.env` variable |
|---|---|---|
| Groq | https://console.groq.com/keys | `GROQ_API_KEY` |
| Gemini | https://aistudio.google.com/apikey | `GEMINI_API_KEY` |

Models are set in `GROQ_MODELS` and `GEMINI_MODELS` (comma-separated, tried left to right).
If every model is out of quota, the chat switches to **Quick mode** and answers menu, price, offer, location and ordering questions without AI.

> ⚠️ Never commit API keys. `.env` is listed in `.gitignore`.

---

## 🛠️ Useful commands

| Command | What it does |
|---|---|
| `php artisan kebah:images` | Create WebP sizes for new images |
| `php artisan kebah:import-gallery` | Import photos from `public/images/gallery` into the admin gallery |
| `php artisan optimize:clear` | Clear all caches (try this first when something looks wrong) |
| `php artisan cache:clear` | Refresh search and AI data immediately |
| `npm run build` | Build CSS/JS for production |

---

## 📁 Project structure

```
app/
├─ Filament/Pages/          Site settings, About us
├─ Filament/Resources/      Food, Category, Offer, Gallery, Messages, Services
├─ Http/Controllers/        Home, Gallery, Search, Chat
├─ Models/                  MenuItem, Category, Festival, Setting, ...
├─ Services/Ai/             ChatService (AI), FallbackBot (Quick mode)
├─ Services/ImageService.php
└─ Support/Img.php          Responsive image helper (srcset)
config/ai.php               AI models, timeout, rate limits
database/seeders/           Initial menu data
resources/
├─ css/app.css              All site styles
├─ js/app.js                Motion, menu, search, gallery, music
├─ js/chat.js               AI chat (lazy-loaded)
└─ views/
   ├─ layouts/app.blade.php
   ├─ components/           header, footer, intro, food-card, chat-widget, ...
   └─ pages/                home, gallery
routes/web.php              Web routes
routes/console.php          kebah:images, kebah:import-gallery
public/images/              Logo, favicons, food photos
```

---

## 🧯 Troubleshooting

| Problem | Fix |
|---|---|
| `No connection could be made ... 3306` | Start MySQL in Laragon |
| `Table ... doesn't exist` | `php artisan migrate` |
| `Route [...] not defined` | `php artisan optimize:clear` |
| Changes don't show | Make sure `npm run dev` is running, then hard refresh (Ctrl+F5) |
| Large image/audio upload fails | Laragon → PHP → set `upload_max_filesize = 20M`, `post_max_size = 25M` |
| AI always in Quick mode | Check the last lines of `storage/logs/laravel.log` (key or model name) |
| Search shows old prices | `php artisan cache:clear` |

---

## 🚀 Before going live

- [ ] `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain.com`
- [ ] Real admin email, strong password, 2FA enabled
- [ ] Real Foodpanda and Foodi links
- [ ] Real phone, WhatsApp, address and Google Maps link
- [ ] Replace stock photos with real restaurant photos
- [ ] Copyright-free music only
- [ ] `npm run build`
- [ ] `php artisan config:cache && php artisan route:cache && php artisan view:cache`
- [ ] Daily backups of the database and `public/images`

---

## 📝 Notes

- Files uploaded from the admin (photos, music) are **not** in Git (see `.gitignore`). Back them up on the server separately.
- Prices, offers and settings live in the database, not in the code.
- All dates and times use the `Asia/Dhaka` timezone.

---

© Kebah. All rights reserved.
