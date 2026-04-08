---
title: Laravel Framework Guide
author: Prepared by Neang Phara
lang: km
fontsize: 11pt
mainfont: Kantumruy Pro
papersize: a4
geometry: margin=2.5cm
header-includes: |
  \usepackage{fancyhdr}
  \pagestyle{fancy}
  \fancyhead[C]{Laravel Framework Guide}
  \fancyfoot[C]{Prepared by Neang Phara}
  \fancyfoot[R]{\thepage}
  \setlength{\parskip}{2pt}
  \setlength{\parindent}{0pt}
---

# ជំពូកទី១៖ សេចក្តីផ្តើម

## ១.១ Laravel គឺជាអ្វី?

Laravel គឺជា PHP Web Application Framework ដែលមានលក្ខណៈទំនើប និងមានភាពងាយស្រួលក្នុងការប្រើប្រាស់។ វាត្រូវបានបង្កើតឡើងដោយ Taylor Otwell ក្នុងឆ្នាំ ២០១១ ហើយបានក្លាយជា Framework មួយដែលពេញនិយមបំផុតសម្រាប់ការអភិវឌ្ឍន៍ Web Application ដោយប្រើ PHP។

Laravel ផ្តល់នូវឧបករណ៍ និងបណ្ណាល័យដ៏មានឥទ្ធិពលជាច្រើនដែលជួយឱ្យអ្នកអភិវឌ្ឍន៍អាចបង្កើត Web Application បានលឿន និងមានប្រសិទ្ធភាព។ វារួមបញ្ចូលនូវលក្ខណៈពិសេសសំខាន់ៗដូចជា៖

- **Eloquent ORM** - សម្រាប់ការធ្វើការជាមួយ Database ដោយងាយស្រួល
- **Blade Templating Engine** - សម្រាប់ការបង្កើត View ដែលមានភាពស្អាត និងអាចប្រើប្រាស់ឡើងវិញបាន
- **Migration System** - សម្រាប់ការគ្រប់គ្រង Database Schema
- **Authentication & Authorization** - សម្រាប់ការផ្ទៀងផ្ទាត់អត្តសញ្ញាណ និងការគ្រប់គ្រងសិទ្ធិ
- **Routing System** - ប្រព័ន្ធ Routing ដែលមានភាពបត់បែន និងងាយស្រួល
- **Queue System** - សម្រាប់ការដំណើរការ Background Jobs
- **Validation** - ប្រព័ន្ធ Validation ដែលមានភាពខ្លាំងក្លា

## ១.២ ហេតុអ្វីត្រូវប្រើ Laravel?

Laravel មានគុណសម្បត្តិជាច្រើនដែលធ្វើឱ្យវាក្លាយជាជម្រើសដ៏ល្អសម្រាប់ការអភិវឌ្ឍន៍ Web Application៖

### ១.២.១ ភាពងាយស្រួលក្នុងការប្រើប្រាស់

Laravel មាន Syntax ដែលស្អាត និងងាយយល់ ធ្វើឱ្យកូដមានភាពអាចអាន និងថែទាំបានល្អ។ វាអនុវត្តតាម MVC (Model-View-Controller) Pattern ដែលជួយឱ្យកូដមានការរៀបចំល្អ។

### ១.២.២ Ecosystem ដែលធំទូលាយ

Laravel មាន Ecosystem ដ៏ធំទូលាយរួមទាំង៖

- **Laravel Forge** - សម្រាប់ការ Deploy និងគ្រប់គ្រង Server
- **Laravel Nova** - Admin Panel ដែលមានភាពទំនើប
- **Laravel Vapor** - Serverless Deployment Platform
- **Laravel Livewire** - សម្រាប់ការបង្កើត Dynamic UI ដោយមិនចាំបាច់ JavaScript Framework
- **Laravel Sanctum** - សម្រាប់ API Authentication
- **Laravel Horizon** - Dashboard សម្រាប់ Queue System

### ១.២.៣ Documentation ល្អ និង Community ធំ

Laravel មាន Documentation ដែលមានគុណភាពខ្ពស់ និង Community ធំដែលសកម្ម។ នេះធ្វើឱ្យងាយស្រួលក្នុងការរៀន និងរកការដោះស្រាយបញ្ហា។

### ១.២.៤ Security

Laravel ផ្តល់នូវការការពារ Security ដូចជា៖

- CSRF (Cross-Site Request Forgery) Protection
- SQL Injection Prevention
- XSS (Cross-Site Scripting) Protection
- Password Hashing តាមស្តង់ដារ

## ១.៣ ការដំឡើង Laravel ជាមួយ Livewire Starter Kit

### ១.៣.១ តម្រូវការប្រព័ន្ធ

មុនពេលដំឡើង Laravel អ្នកត្រូវការ៖

- **PHP >= 8.3** - ភាសា PHP កំណែចុងក្រោយ
- **Composer** - PHP Dependency Manager
- **Database** - MySQL, PostgreSQL, SQLite, ឬ SQL Server
- **Node.js & NPM** - សម្រាប់ការគ្រប់គ្រង Frontend Assets

### ១.៣.២ ការដំឡើងតាមរយៈ Composer

ដើម្បីបង្កើត Laravel Project ថ្មីជាមួយ Livewire Starter Kit អ្នកអាចប្រើពាក្យបញ្ជាខាងក្រោម៖

```bash
composer create-project laravel/livewire-starter-kit my-blog
```

ពាក្យបញ្ជានេះនឹង៖

1. Download Laravel Framework និង Dependencies ទាំងអស់
2. បង្កើត Project Structure
3. ដំឡើង Livewire និង Flux UI Components
4. រៀបចំ Authentication System ជាមួយ Laravel Fortify

### ១.៣.៣ ការកំណត់រចនាសម្ព័ន្ធ

បន្ទាប់ពីដំឡើង អ្នកត្រូវកំណត់រចនាសម្ព័ន្ធមូលដ្ឋាន៖

#### ១. បង្កើត Environment File

```bash
cp .env.example .env
```

#### ២. បង្កើត Application Key

```bash
php artisan key:generate
```

#### ៣. កំណត់រចនាសម្ព័ន្ធ Database

កែសម្រួលឯកសារ `.env` ដើម្បីកំណត់ទិន្នន័យ Database៖

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=my_blog
DB_USERNAME=root
DB_PASSWORD=
```

សម្រាប់ការអភិវឌ្ឍន៍ដំបូង អ្នកអាចប្រើ SQLite៖

```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite
```

#### ៤. Run Migrations

```bash
php artisan migrate
```

#### ៥. ដំឡើង Frontend Dependencies

```bash
npm install
npm run dev
```

### ១.៣.៤ ការដំណើរការ Development Server

អ្នកអាចដំណើរការ Laravel Development Server ដោយប្រើ៖

```bash
php artisan serve
```

ឬប្រសិនបើអ្នកប្រើ Laravel Herd អ្នកអាចចូលប្រើតាមរយៈ `http://your-project.test`

សម្រាប់ការដំណើរការ Service ទាំងអស់ភ្លាមៗ (Server, Queue, Logs, Vite)៖

```bash
composer run dev
```

## ១.៤ រចនាសម្ព័ន្ធថតឯកសារ (Folder Structure)

Laravel Project មានរចនាសម្ព័ន្ធថតឯកសារដែលមានការរៀបចំល្អ។ យើងនឹងពិនិត្យមើលថតសំខាន់ៗ៖

### ១.៤.១ ថត `app/`

នេះជាថតដែលមាន Application Core Logic៖

#### `app/Models/`
ផ្ទុក Eloquent Models ដែលតំណាងឱ្យ Database Tables។

```php
app/Models/User.php        // Model សម្រាប់តារាង users
```

#### `app/Http/Controllers/`
ផ្ទុក HTTP Controllers ដែលគ្រប់គ្រង Request Logic។

```php
app/Http/Controllers/Controller.php  // Base Controller
```

#### `app/Livewire/`
ផ្ទុក Livewire Components សម្រាប់ Dynamic UI។

```php
app/Livewire/Actions/Logout.php  // Action សម្រាប់ការ Logout
```

#### `app/Actions/`
ផ្ទុក Action Classes ដែលដោះស្រាយ Business Logic ជាក់លាក់មួយ។

```php
app/Actions/Fortify/CreateNewUser.php      // បង្កើត User ថ្មី
app/Actions/Fortify/ResetUserPassword.php  // Reset Password
```

#### `app/Concerns/`
ផ្ទុក Traits ដែលអាចប្រើប្រាស់ឡើងវិញបាន។

```php
app/Concerns/ProfileValidationRules.php   // Validation Rules សម្រាប់ Profile
app/Concerns/PasswordValidationRules.php  // Validation Rules សម្រាប់ Password
```

#### `app/Providers/`
ផ្ទុក Service Providers ដែលប្រើសម្រាប់ Bootstrapping Application។

```php
app/Providers/AppServiceProvider.php      // Service Provider មូលដ្ឋាន
app/Providers/FortifyServiceProvider.php  // Fortify Configuration
```

### ១.៤.២ ថត `bootstrap/`

ផ្ទុកឯកសារ Bootstrapping Framework និង Cache Files សម្រាប់ Performance Optimization។

```
bootstrap/app.php           // Application Bootstrap
bootstrap/cache/            // Framework Cache Files
```

### ១.៤.៣ ថត `config/`

ផ្ទុកឯកសារ Configuration ទាំងអស់៖

```
config/app.php              // Application Configuration
config/database.php         // Database Configuration
config/fortify.php          // Fortify Authentication Configuration
config/auth.php             // Authentication Configuration
config/cache.php            // Cache Configuration
config/mail.php             // Mail Configuration
config/queue.php            // Queue Configuration
```

### ១.៤.៤ ថត `database/`

ផ្ទុកឯកសារទាក់ទងនឹង Database៖

#### `database/migrations/`
ផ្ទុក Migration Files សម្រាប់ Database Schema។

```php
database/migrations/0001_01_01_000000_create_users_table.php
database/migrations/0001_01_01_000001_create_cache_table.php
database/migrations/0001_01_01_000002_create_jobs_table.php
database/migrations/2025_08_14_170933_add_two_factor_columns_to_users_table.php
```

#### `database/factories/`
ផ្ទុក Model Factories សម្រាប់ការបង្កើត Test Data។

```php
database/factories/UserFactory.php  // Factory សម្រាប់ User Model
```

#### `database/seeders/`
ផ្ទុក Database Seeders សម្រាប់ការបញ្ចូល Sample Data។

```php
database/seeders/DatabaseSeeder.php  // Main Seeder
```

### ១.៤.៥ ថត `public/`

ថត Public-facing ដែល Web Server ចង្អុលទៅ។ ឯកសារទាំងអស់នៅក្នុងថតនេះអាចចូលប្រើបានជាសាធារណៈ។

```
public/index.php            // Entry Point សម្រាប់ Application
public/build/               // Compiled Assets (CSS, JS)
public/.htaccess            // Apache Rewrite Rules
```

### ១.៤.៦ ថត `resources/`

ផ្ទុក Views, Raw Assets, និង Language Files៖

#### `resources/views/`
ផ្ទុក Blade Templates ទាំងអស់។

```
resources/views/welcome.blade.php           // ទំព័រ Welcome
resources/views/dashboard.blade.php         // ទំព័រ Dashboard
resources/views/layouts/app.blade.php       // Layout មូលដ្ឋាន
resources/views/layouts/auth.blade.php      // Layout សម្រាប់ Authentication
resources/views/components/                 // Blade Components
resources/views/pages/auth/                 // Authentication Pages
resources/views/pages/settings/             // Settings Pages (Livewire)
resources/views/flux/                       // Flux UI Component Overrides
```

#### `resources/css/`
ផ្ទុក CSS Files មុនពេល Compile។

```css
resources/css/app.css       // Main CSS File (Tailwind CSS)
```

#### `resources/js/`
ផ្ទុក JavaScript Files មុនពេល Compile។

```javascript
resources/js/app.js         // Main JavaScript File
```

### ១.៤.៧ ថត `routes/`

ផ្ទុកឯកសារ Route Definitions ទាំងអស់៖

```php
routes/web.php              // Web Routes
routes/settings.php         // Settings Routes (Livewire Pages)
routes/console.php          // Console Commands
```

ឧទាហរណ៍ `routes/web.php`:

```php
Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
```

### ១.៤.៨ ថត `storage/`

ផ្ទុកឯកសារដែល Application បង្កើត (Logs, Uploaded Files, Cache, Session)៖

```
storage/app/                // Uploaded Files
storage/framework/          // Framework Generated Files
storage/logs/               // Application Logs
```

### ១.៤.៩ ថត `tests/`

ផ្ទុក Automated Tests៖

```
tests/Feature/              // Feature Tests
tests/Unit/                 // Unit Tests
tests/Pest.php              // Pest Configuration
```

Project នេះប្រើ **Pest PHP Testing Framework** សម្រាប់ការសរសេរ Tests។

### ១.៤.១០ ថត `vendor/`

ផ្ទុក Composer Dependencies ទាំងអស់។ ថតនេះត្រូវបាន Git Ignore ហើយនឹងត្រូវបានបង្កើតឡើងវិញពេល Run `composer install`។

### ១.៤.១១ ឯកសារសំខាន់ៗនៅ Root

#### `composer.json`
កំណត់ PHP Dependencies និង Scripts។

```json
{
    "require": {
        "php": "^8.3",
        "laravel/framework": "^13.0",
        "livewire/livewire": "^4.1",
        "livewire/flux": "^2.12.0"
    },
    "scripts": {
        "dev": "...",
        "test": "...",
        "lint": "..."
    }
}
```

#### `package.json`
កំណត់ Frontend Dependencies (NPM)។

```json
{
    "dependencies": {
        "tailwindcss": "^4.0.7",
        "vite": "^8.0.0"
    },
    "scripts": {
        "dev": "vite",
        "build": "vite build"
    }
}
```

#### `vite.config.js`
Configuration សម្រាប់ Vite (Frontend Build Tool)។

```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
```

#### `.env`
ឯកសារ Environment Configuration (មិនត្រូវ Commit ទៅ Git)។

#### `artisan`
Command-line Tool សម្រាប់ Laravel។

```bash
php artisan list              // មើល Commands ទាំងអស់
php artisan make:model Post   // បង្កើត Model ថ្មី
php artisan migrate           // Run Migrations
php artisan test              // Run Tests
```

#### `phpunit.xml` / `pest.php`
Configuration សម្រាប់ Testing Framework។

#### `pint.json`
Configuration សម្រាប់ Laravel Pint (Code Style Formatter)។

## ១.៥ Livewire Single-File Components (SFC)

Project នេះប្រើ **Livewire Single-File Component** Pattern ដែលមានលក្ខណៈពិសេស៖

### ១.៥.១ ឯកសារមានបុព្វបទ ⚡

Livewire Pages ប្រើ emoji ⚡ ជាបុព្វបទក្នុងឈ្មោះឯកសារ៖

```
resources/views/pages/settings/⚡profile.blade.php
resources/views/pages/settings/⚡security.blade.php
resources/views/pages/settings/⚡appearance.blade.php
```

### ១.៥.២ រចនាសម្ព័ន្ធ Component

Livewire SFC រួមបញ្ចូល PHP Logic និង Blade Template នៅក្នុងឯកសារតែមួយ៖

```php
<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Profile settings')] class extends Component {
    public string $name = '';
    public string $email = '';

    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    public function updateProfile(): void
    {
        // Update logic...
    }
}; ?>

<div>
    <flux:heading>Profile Information</flux:heading>

    <flux:input wire:model="name" label="Name" />
    <flux:input wire:model="email" label="Email" />

    <flux:button wire:click="updateProfile">Update</flux:button>
</div>
```

### ១.៥.៣ Route Registration

Livewire Pages ត្រូវបាន Register ប្រើ `Route::livewire()`៖

```php
Route::livewire('settings/profile', 'pages::settings.profile')
    ->name('profile.edit');
```

---

នេះគឺជាចំណុចចាប់ផ្តើមមូលដ្ឋានសម្រាប់ការយល់ដឹងអំពី Laravel និងរចនាសម្ព័ន្ធរបស់វា។ នៅក្នុងជំពូកបន្ទាប់ យើងនឹងរៀនអំពីការបង្កើត Models, Controllers, និង Views ដោយលម្អិត។
