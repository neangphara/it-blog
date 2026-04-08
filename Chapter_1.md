# ជំពូកទី ១៖ ការណែនាំអំពី Laravel និងការរៀបចំគម្រោង

## ១. ការណែនាំអំពី Laravel (Introduction to Laravel)

Laravel គឺជា PHP Framework ដ៏ពេញនិយម និងមានឥទ្ធិពលបំផុតមួយសម្រាប់ការបង្កើតគេហទំព័រ (Web Applications) ទំនើបៗ។ វាត្រូវបានបង្កើតឡើងដោយផ្អែកលើស្ថាបត្យកម្ម MVC (Model-View-Controller) ដែលជួយឱ្យការសរសេរកូដមានរបៀបរៀបរយ ងាយស្រួលយល់ និងងាយស្រួលក្នុងការថែទាំ។

គម្រោងនេះប្រើប្រាស់ **Laravel 13** រួមជាមួយ **Livewire 4** និង **Flux UI** ដែលជាបច្ចេកវិទ្យាចុងក្រោយបំផុតសម្រាប់បង្កើត Full-stack Applications ដោយប្រើតែ PHP ជាចម្បង។

## ២. ការដំឡើង និងការរៀបចំបរិស្ថានអភិវឌ្ឍន៍ (Installation & Setup)

ដើម្បីដំណើរការគម្រោង Laravel យើងត្រូវការកម្មវិធីសម្រាប់បង្កើត Local Server។ នៅក្នុងគម្រោងនេះ យើងប្រើប្រាស់ **Laravel Herd**។

### ២.១. អ្វីទៅជា Laravel Herd?
**Laravel Herd** គឺជាកម្មវិធី Native macOS ដែលជួយរៀបចំបរិស្ថាន PHP ឱ្យបានលឿនបំផុត។ វាមានមកជាមួយស្រាប់នូវ PHP, Nginx, និង DNS ដែលជួយឱ្យយើងមិនចាំបាច់រៀបចំកូដស្មុគស្មាញ (Zero-config)។

### ២.២. ជំហាននៃការដំឡើង
១. **ទាញយក និងដំឡើង Herd**: ទៅកាន់ [herd.laravel.com](https://herd.laravel.com) ដើម្បីទាញយក និងដំឡើងកម្មវិធី។
២. **កំណត់ទីតាំងគម្រោង**: បើក Herd Settings រួចកំណត់ថត (Folder) ដែលអ្នកចង់ដាក់គម្រោងរបស់អ្នក (ឧទាហរណ៍៖ `~/Herd`)។
៣. **ដំឡើង Laravel Installer**: បើក Terminal រួចវាយបញ្ជា៖
   ```bash
   composer global require laravel/installer
   ```
៤. **បង្កើតគម្រោងថ្មី**: ចូលទៅកាន់ថត Herd របស់អ្នកក្នុង Terminal រួចវាយបញ្ជា៖
   ```bash
   laravel new it-blog
   ```
   *ក្នុងពេលដំឡើង អ្នកអាចជ្រើសរើស Livewire, SQLite, និង Pest PHP ដើម្បីឱ្យដូចទៅនឹងគម្រោងបច្ចុប្បន្ន។*

៥. **ចូលទៅកាន់វេបសាយ**: បន្ទាប់ពីដំឡើងរួច អ្នកអាចបើក Browser ហើយវាយអាសយដ្ឋាន៖
   `http://it-blog.test` (Herd នឹងរៀបចំ Domain `.test` ឱ្យយើងដោយស្វ័យប្រវត្តិ)។

### ២.៣. ការប្រើប្រាស់បញ្ជា Herd (Herd CLI)
អ្នកអាចប្រើប្រាស់ Terminal ដើម្បីគ្រប់គ្រងសេវាកម្មផ្សេងៗ៖
- `herd list`: បង្ហាញបញ្ជីគេហទំព័រទាំងអស់។
- `herd php:list`: បង្ហាញកំណែ PHP ដែលមាន។
- `herd isolate`: កំណត់កំណែ PHP ជាក់លាក់សម្រាប់គម្រោងនីមួយៗ។

### ២.៤. ការប្រើប្រាស់ phpMyAdmin ជាមួយ Laravel Herd
Laravel Herd មិនមាន phpMyAdmin មកជាមួយស្រាប់ទេ ប៉ុន្តែអ្នកអាចដំឡើងវាបានយ៉ាងងាយស្រួល៖
១. **ទាញយក phpMyAdmin**: ចូលទៅកាន់ [phpmyadmin.net](https://www.phpmyadmin.net/) ហើយទាញយកឯកសារ `.zip`។
២. **ដាក់ក្នុងថត Herd**: ពន្លាឯកសារ (Extract) ហើយប្ដូរឈ្មោះ Folder ទៅជា `phpmyadmin` រួចយកវាទៅដាក់ក្នុងថត Herd របស់អ្នក (ឧទាហរណ៍៖ `~/Herd/phpmyadmin`)។
៣. **ចូលប្រើប្រាស់**: បើក Browser ហើយវាយអាសយដ្ឋាន៖ `http://phpmyadmin.test`។
៤. **សេវាកម្ម Database**: បើអ្នកប្រើ Herd Pro អ្នកអាចបើក Database Service បានភ្លាមៗ។ បើអ្នកប្រើ Herd Free អ្នកគួរដំឡើង **DBngin** ដើម្បីបង្កើត MySQL Server។

### ២.៥. ការកំណត់ Database ក្នុងឯកសារ .env
ដើម្បីឱ្យ Laravel ស្គាល់ Database យើងត្រូវកំណត់ក្នុងឯកសារ `.env`៖
១. បើកឯកសារ `.env` ក្នុង VS Code។
២. រកមើលផ្នែក Database (ប្រសិនបើប្រើ MySQL)៖
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=it_blog
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *សម្គាល់៖ ប្រសិនបើប្រើ SQLite (ដែលជា Default របស់ Laravel 13) អ្នកគ្រាន់តែកំណត់ `DB_CONNECTION=sqlite` នោះវានឹងបង្កើតឯកសារ `database.sqlite` ឱ្យអ្នកដោយស្វ័យប្រវត្តិ។*

### ២.៦. ការដំណើរការ Migration
Migration គឺជាការបង្កើតតារាងក្នុង Database តាមរយៈកូដ PHP៖
១. បង្កើត Database ថ្មីក្នុង phpMyAdmin (ឧទាហរណ៍ឈ្មោះ `it_blog`)។
២. នៅក្នុង Terminal វាយបញ្ជា៖
   ```bash
   php artisan migrate
   ```
៣. ប្រសិនបើជោគជ័យ អ្នកនឹងឃើញបញ្ជីតារាង (Tables) ដូចជា `users`, `password_reset_tokens` ក្នុង Database របស់អ្នក។

## ៣. រចនាសម្ព័ន្ធគម្រោង (Project Structure)

ខាងក្រោមនេះគឺជាការពន្យល់អំពីថត (Folders) និងឯកសារសំខាន់ៗក្នុងគម្រោង Laravel៖

*   **`app/`**: ជាកន្លែងផ្ទុកកូដស្នូលនៃកម្មវិធី រួមមាន Models, Controllers, Livewire Components និង Providers។
*   **`bootstrap/`**: មានផ្ទុកឯកសារសម្រាប់ចាប់ផ្ដើមដំណើរការ Framework និងការកំណត់ការ cache ផ្សេងៗ។
*   **`config/`**: ផ្ទុកឯកសារកំណត់ផ្សេងៗរបស់កម្មវិធី (Configuration files) ដូចជា database, mail, session ជាដើម។
*   **`database/`**: ប្រើសម្រាប់គ្រប់គ្រងមូលដ្ឋានទិន្នន័យ រួមមាន Migrations (បង្កើតតារាង), Factories និង Seeders (បង្កើតទិន្នន័យគំរូ)។
*   **`public/`**: ជាចំណុចចាប់ផ្ដើមរបស់កម្មវិធី (Entry point) ដែលមានឯកសារ `index.php` និងឯកសារសាធារណៈដូចជា រូបភាព, CSS, និង JavaScript។
*   **`resources/`**: ជាកន្លែងផ្ទុកឯកសារសម្រាប់បង្ហាញផ្នែកខាងមុខ (Frontend) រួមមាន Blade views, CSS, និង JavaScript files។
*   **`routes/`**: ប្រើសម្រាប់កំណត់ផ្លូវ (URLs) នៃកម្មវិធី។ ឯកសារ `web.php` គឺជាកន្លែងដែលយើងកំណត់ផ្លូវសម្រាប់គេហទំព័រ។
*   **`storage/`**: ប្រើសម្រាប់រក្សាទុកឯកសារដែលកម្មវិធីបង្កើតឡើង ដូចជា Logs, Cache, និងឯកសារដែលអ្នកប្រើប្រាស់ upload។
*   **`tests/`**: ផ្ទុកកូដសម្រាប់ធ្វើតេស្តកម្មវិធី (Automated Tests) ដោយប្រើប្រាស់ **Pest PHP**។
*   **`vendor/`**: ផ្ទុកបណ្ណាល័យខាងក្រៅ (Composer dependencies) ដែល Laravel ត្រូវការដើម្បីដំណើរការ។
*   **`.env`**: ជាឯកសារសម្រាប់កំណត់បរិស្ថាន (Environment variables) ដូចជាឈ្មោះ Database, Password និង API Keys ផ្សេងៗ។

---
ជំពូកបន្ទាប់ យើងនឹងសិក្សាអំពីការបង្កើត Route និង View ដំបូងរបស់យើង!
