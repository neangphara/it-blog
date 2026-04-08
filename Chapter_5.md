# ជំពូកទី ៥៖ Database និង Migrations

ក្នុងជំពូកនេះ យើងនឹងសិក្សាអំពី **Database** (មូលដ្ឋានទិន្នន័យ) និង **Migrations** (ការផ្លាស់ប្តូររចនាសម្ព័ន្ធ Database)។ យើងនឹងបង្កើតតារាង `categories` និង `blogs` ដើម្បីរក្សាទុកទិន្នន័យអត្ថបទរបស់យើង។

---

## ១. អ្វីទៅជា Database?

**Database** គឺជាកន្លែងរក្សាទុកទិន្នន័យដែលមានរចនាសម្ព័ន្ធ។ វាដូចជា Excel ដែលមានច្រើន Sheet (តារាង) និងរក្សាទុកទិន្នន័យជាច្រើនលាន។

### ១.១. ហេតុអ្វីត្រូវប្រើ Database?

**❌ ដោយមិនប្រើ Database (រក្សាក្នុង Code):**
```php
$blogs = [
    ['title' => 'អត្ថបទ 1', 'content' => '...'],
    ['title' => 'អត្ថបទ 2', 'content' => '...'],
];
```

**បញ្ហា:**
- បាត់បង់ទិន្នន័យនៅពេល Refresh
- មិនអាចរក្សាទុកទិន្នន័យច្រើន
- ពិបាកស្វែងរក និងតម្រៀប

**✅ ប្រើ Database:**
- រក្សាទុកអចិន្ត្រៃយ៍
- ស្វែងរកលឿន
- គ្រប់គ្រងទិន្នន័យច្រើនលាន
- មានសុវត្ថិភាព

### ១.២. Database ដែល Laravel គាំទ្រ

| Database | ពណ៌នា | ប្រើសម្រាប់ |
|----------|--------|-------------|
| **MySQL** | Database ពេញនិយមបំផុត | គ្រប់គម្រោង |
| **PostgreSQL** | មានមុខងារខ្លាំង | គម្រោងធំ, Complex queries |
| **SQLite** | ឯកសារតូចមួយ | Testing, គម្រោងតូច |
| **SQL Server** | របស់ Microsoft | Windows servers |

**ចំណាំ:** គម្រោងរបស់យើងប្រើ **SQLite** ដោយសារវាងាយស្រួលសម្រាប់សិក្សា។

---

## ២. គោលគំនិតមូលដ្ឋាននៃ Database

### ២.១. រចនាសម្ព័ន្ធ Database

```
Database (it-blog)
├── Table: users
│   ├── id
│   ├── name
│   ├── email
│   └── password
│
├── Table: categories
│   ├── id
│   ├── name
│   └── slug
│
└── Table: blogs
    ├── id
    ├── title
    ├── category_id  → ទាក់ទងទៅ categories.id
    └── user_id      → ទាក់ទងទៅ users.id
```

### ២.២. Tables (តារាង)

**Table** គឺដូចជា Excel Sheet មួយ។ ឧ. Table `users` រក្សាទុកអ្នកប្រើប្រាស់ទាំងអស់។

### ២.៣. Columns (ជួរឈរ)

**Column** គឺជាប្រភេទទិន្នន័យ។ ឧ. Column `name` រក្សាទុកឈ្មោះ។

### ២.៤. Rows (ជួរផ្តេក)

**Row** គឺជាទិន្នន័យមួយ។ ឧ. Row មួយ = អ្នកប្រើប្រាស់ម្នាក់។

**ឧទាហរណ៍តារាង `users`:**

| id | name | email | password |
|----|------|-------|----------|
| 1 | សុខា | sokha@example.com | ****** |
| 2 | ចន្ទា | chantha@example.com | ****** |

### ២.៥. Data Types (ប្រភេទទិន្នន័យ)

| Data Type | ពណ៌នា | ឧទាហរណ៍ |
|-----------|--------|----------|
| `string` | អត្ថបទខ្លី (0-255 តួអក្សរ) | ឈ្មោះ, អ៊ីមែល |
| `text` | អត្ថបទវែង | ខ្លឹមសារអត្ថបទ |
| `integer` | លេខគត់ | ចំនួនមើល, អាយុ |
| `bigInteger` | លេខគត់ធំ | ID (Primary Key) |
| `boolean` | true/false | បោះផ្សាយ ឬ មិនបោះផ្សាយ |
| `date` | កាលបរិច្ឆេទ | 2025-01-15 |
| `datetime` | កាលបរិច្ឆេទ + ម៉ោង | 2025-01-15 10:30:00 |
| `timestamp` | Unix timestamp | created_at, updated_at |
| `json` | JSON data | Settings, metadata |

---

## ៣. អ្វីទៅជា Migrations?

**Migration** គឺជាឯកសារដែលកំណត់រចនាសម្ព័ន្ធ Database។ វាដូចជា "កំណត់ត្រា" នៃការផ្លាស់ប្តូរ Database។

### ៣.១. ហេតុអ្វីត្រូវប្រើ Migrations?

**❌ ដោយមិនប្រើ Migration:**
- ត្រូវបង្កើតតារាងដោយដៃ
- ពិបាកចែករំលែកជាមួយក្រុម
- បាត់បង់ប្រវត្តិការផ្លាស់ប្តូរ

**✅ ប្រើ Migration:**
- បង្កើតតារាងដោយ Code
- ងាយស្រួលចែករំលែក (Git)
- Rollback បាន
- មានប្រវត្តិច្បាស់លាស់

### ៣.២. Migration Files

Migration files រក្សាទុកនៅ `database/migrations/`

**ឧទាហរណ៍:**
```
database/migrations/
├── 2024_01_01_000000_create_users_table.php
├── 2025_01_15_100000_create_categories_table.php
└── 2025_01_15_100001_create_blogs_table.php
```

**ទម្រង់ឈ្មោះ:** `YYYY_MM_DD_HHMMSS_description.php`

---

## ៤. Database Relationships (ទំនាក់ទំនងរវាងតារាង)

### ៤.១. One-to-Many (មួយទៅច្រើន)

**ឧទាហរណ៍:** ប្រភេទមួយ មានអត្ថបទច្រើន

```
categories (One)      blogs (Many)
├── id: 1             ├── id: 1, category_id: 1
├── name: Laravel     ├── id: 2, category_id: 1
                      └── id: 3, category_id: 1
```

**ពន្យល់:**
- ប្រភេទ "Laravel" មានអត្ថបទ 3
- អត្ថបទនីមួយៗមានតែប្រភេទមួយ

### ៤.២. Foreign Key (កូនសោរបរទេស)

**Foreign Key** គឺ Column មួយដែលចង្អុលទៅ Primary Key នៃតារាងផ្សេង។

```php
// blogs table
$table->foreignId('category_id')
      ->constrained()
      ->onDelete('cascade');
```

**ពន្យល់:**
- `foreignId('category_id')` - បង្កើត Column ទាក់ទង
- `->constrained()` - ទាក់ទងទៅតារាង `categories`
- `->onDelete('cascade')` - លុបអត្ថបទនៅពេលលុបប្រភេទ

---

## ៥. ការរចនា Database សម្រាប់ IT Blog

### ៥.១. ERD (Entity Relationship Diagram)

```
┌─────────────┐         ┌──────────────┐         ┌─────────────┐
│   users     │         │ categories   │         │   blogs     │
├─────────────┤         ├──────────────┤         ├─────────────┤
│ id          │────┐    │ id           │────┐    │ id          │
│ name        │    │    │ name         │    │    │ title       │
│ email       │    │    │ slug         │    │    │ slug        │
│ password    │    │    │ description  │    │    │ excerpt     │
└─────────────┘    │    └──────────────┘    │    │ content     │
                   │                         │    │ user_id     │──→ users.id
                   │                         └───→│ category_id │──→ categories.id
                   └──────────────────────────────│             │
                                                  │ status      │
                                                  │ views_count │
                                                  └─────────────┘
```

### ៥.២. Table Structure

#### Table: `categories`
| Column | Type | Description |
|--------|------|-------------|
| `id` | bigInteger | Primary Key (ID ប្រភេទ) |
| `name` | string | ឈ្មោះប្រភេទ |
| `slug` | string | URL slug |
| `description` | text | ពណ៌នា |
| `created_at` | timestamp | ពេលបង្កើត |
| `updated_at` | timestamp | ពេលកែប្រែចុងក្រោយ |

#### Table: `blogs`
| Column | Type | Description |
|--------|------|-------------|
| `id` | bigInteger | Primary Key (ID អត្ថបទ) |
| `user_id` | bigInteger | អ្នកនិពន្ធ (FK → users) |
| `category_id` | bigInteger | ប្រភេទ (FK → categories) |
| `title` | string | ចំណងជើង |
| `slug` | string | URL slug |
| `excerpt` | text | សង្ខេប |
| `content` | longText | ខ្លឹមសារពេញលេញ |
| `featured_image` | string | រូបភាពបង្ហាញ (nullable) |
| `status` | enum | draft, published |
| `views_count` | integer | ចំនួនមើល (default: 0) |
| `published_at` | datetime | ពេលបោះផ្សាយ (nullable) |
| `created_at` | timestamp | ពេលបង្កើត |
| `updated_at` | timestamp | ពេលកែប្រែ |

---

## ៦. លំហាត់អនុវត្ត៖ បង្កើត Migrations

### 📝 លំហាត់ទី ១៖ ពិនិត្យមើល Database Configuration

#### ជំហាន ១.១: មើលឯកសារ `.env`

```bash
cat .env | grep DB_
```

**អ្នកគួរឃើញ:**
```env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```

**💡 ពន្យល់:**
- `DB_CONNECTION=sqlite` - យើងប្រើ SQLite
- ឯកសារ Database: `database/database.sqlite`

#### ជំហាន ១.២: ត្រួតពិនិត្យឯកសារ Database

```bash
ls -lh database/database.sqlite
```

បើមិនមានឯកសារ សូមបង្កើត:
```bash
touch database/database.sqlite
```

---

### 📝 លំហាត់ទី ២៖ បង្កើត Migration សម្រាប់តារាង Categories

#### ជំហាន ២.១: បង្កើត Migration File

```bash
php artisan make:migration create_categories_table
```

**Output:**
```
INFO  Migration [database/migrations/2025_01_15_100000_create_categories_table.php] created successfully.
```

#### ជំហាន ២.២: កែឯកសារ Migration

បើកឯកសារ `database/migrations/XXXX_create_categories_table.php`:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
```

**💡 ពន្យល់ Code:**

| Code | ពន្យល់ |
|------|--------|
| `Schema::create('categories', ...)` | បង្កើតតារាង `categories` |
| `$table->id()` | Column `id` (Primary Key) |
| `$table->string('name')` | Column `name` (VARCHAR 255) |
| `->unique()` | តម្លៃមិនអាចដូចគ្នា |
| `->nullable()` | អាចទទេបាន (NULL) |
| `$table->timestamps()` | បង្កើត `created_at` និង `updated_at` |
| `Schema::dropIfExists(...)` | លុបតារាង (សម្រាប់ Rollback) |

---

### 📝 លំហាត់ទី ៣៖ បង្កើត Migration សម្រាប់តារាង Blogs

#### ជំហាន ៣.១: បង្កើត Migration File

```bash
php artisan make:migration create_blogs_table
```

#### ជំហាន ៣.២: កែឯកសារ Migration

បើកឯកសារ `database/migrations/XXXX_create_blogs_table.php`:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();

            // Relationships (Foreign Keys)
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->foreignId('category_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Basic Information
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content');

            // Media
            $table->string('featured_image')->nullable();

            // Status & Metadata
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->integer('views_count')->default(0);
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
```

**💡 ពន្យល់ Code សំខាន់ៗ:**

| Code | ពន្យល់ |
|------|--------|
| `$table->foreignId('user_id')` | Foreign Key ទៅតារាង `users` |
| `->constrained()` | ភ្ជាប់ទំនាក់ទំនង |
| `->onDelete('cascade')` | លុបអត្ថបទនៅពេលលុប user/category |
| `$table->longText('content')` | អត្ថបទវែង (4GB) |
| `$table->enum('status', [...])` | តម្លៃជាក់លាក់ (draft ឬ published) |
| `->default('draft')` | តម្លៃលំនាំដើម |
| `$table->timestamp('published_at')` | កាលបរិច្ឆេទបោះផ្សាយ |

---

### 📝 លំហាត់ទី ៤៖ Run Migrations

#### ជំហាន ៤.១: Run Migration Command

```bash
php artisan migrate
```

**Output:**
```
INFO  Preparing database.

  Creating migration table ................................................ 25ms DONE

INFO  Running migrations.

  2014_10_12_000000_create_users_table ........................... 15ms DONE
  2014_10_12_100000_create_password_reset_tokens_table ........... 8ms DONE
  2019_08_19_000000_create_failed_jobs_table ..................... 10ms DONE
  2019_12_14_000001_create_personal_access_tokens_table .......... 12ms DONE
  2025_01_15_100000_create_categories_table ...................... 7ms DONE
  2025_01_15_100001_create_blogs_table ........................... 9ms DONE
```

**💡 ពន្យល់:**
- Laravel បង្កើតតារាងទាំងអស់ក្នុង Database
- តារាង `migrations` រក្សាទុកប្រវត្តិ

#### ជំហាន ៤.២: ពិនិត្យមើលតារាងដែលបានបង្កើត

```bash
php artisan db:show
```

**ឬប្រើ Tinker:**
```bash
php artisan tinker
```

```php
Schema::hasTable('categories'); // => true
Schema::hasTable('blogs');      // => true

// មើល Columns
Schema::getColumnListing('categories');
// => ["id", "name", "slug", "description", "created_at", "updated_at"]

Schema::getColumnListing('blogs');
// => ["id", "user_id", "category_id", "title", "slug", ...]
```

---

### 📝 លំហាត់ទី ៥៖ បញ្ចូលទិន្នន័យសាកល្បង (Seeding)

#### ជំហាន ៥.១: បង្កើត Seeder សម្រាប់ Categories

```bash
php artisan make:seeder CategorySeeder
```

កែឯកសារ `database/seeders/CategorySeeder.php`:

```php
<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Laravel',
                'slug' => 'laravel',
                'description' => 'អត្ថបទអំពី Laravel Framework',
            ],
            [
                'name' => 'Blade Engine',
                'slug' => 'blade-engine',
                'description' => 'ការប្រើប្រាស់ Blade Template Engine',
            ],
            [
                'name' => 'Tailwind CSS',
                'slug' => 'tailwind-css',
                'description' => 'Utility-First CSS Framework',
            ],
            [
                'name' => 'Livewire',
                'slug' => 'livewire',
                'description' => 'Full-stack framework សម្រាប់ Laravel',
            ],
            [
                'name' => 'Flux UI',
                'slug' => 'flux-ui',
                'description' => 'UI Components សម្រាប់ Livewire',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
```

#### ជំហាន ៥.២: ហៅ Seeder ពី DatabaseSeeder

កែឯកសារ `database/seeders/DatabaseSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // បង្កើត User សាកល្បង
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Run CategorySeeder
        $this->call([
            CategorySeeder::class,
        ]);
    }
}
```

#### ជំហាន ៥.៣: Run Seeder

```bash
php artisan db:seed
```

**Output:**
```
INFO  Seeding database.

  Database\Seeders\CategorySeeder ................................. 50ms DONE
```

#### ជំហាន ៥.៤: ពិនិត្យទិន្នន័យ

```bash
php artisan tinker
```

```php
\App\Models\Category::all();
// ឬ
\App\Models\Category::count(); // => 5
```

---

## ៧. Migration Commands ដែលមានប្រយោជន៍

### ៧.១. Commands មូលដ្ឋាន

```bash
# Run migrations ទាំងអស់
php artisan migrate

# Rollback migration batch ចុងក្រោយ
php artisan migrate:rollback

# Rollback migrations ទាំងអស់
php artisan migrate:reset

# Rollback + Migrate ឡើងវិញ
php artisan migrate:refresh

# Refresh + Run seeders
php artisan migrate:refresh --seed

# Drop តារាងទាំងអស់ + Migrate
php artisan migrate:fresh

# Fresh + Seed
php artisan migrate:fresh --seed
```

### ៧.២. ពេលណាប្រើ Command ណា?

| Command | ប្រើសម្រាប់ |
|---------|-------------|
| `migrate` | Run migrations ថ្មី |
| `migrate:rollback` | Undo migration ចុងក្រោយ |
| `migrate:refresh` | Reset + Migrate (រក្សា Data) |
| `migrate:fresh` | Drop all + Migrate (បាត់ Data) |
| `--seed` | Run seeders បន្ទាប់ពី migrate |

**⚠️ ប្រយ័ត្ន:**
- `migrate:fresh` នឹងលុបទិន្នន័យទាំងអស់!
- ប្រើ `migrate:rollback` សម្រាប់ Undo

---

## ៨. Column Modifiers (តម្រូវការបន្ថែម)

### ៨.១. Constraints

```php
// NOT NULL (មិនអាចទទេ)
$table->string('name')->nullable();

// UNIQUE (មិនអាចដូចគ្នា)
$table->string('email')->unique();

// DEFAULT (តម្លៃលំនាំដើម)
$table->string('status')->default('active');
$table->integer('views')->default(0);

// UNSIGNED (តែលេខវិជ្ជមាន)
$table->integer('age')->unsigned();

// COMMENT
$table->string('name')->comment('ឈ្មោះអ្នកប្រើប្រាស់');
```

### ៨.២. Indexes (សន្ទស្សន៍)

```php
// Primary Key (បានដាក់រួចដោយ id())
$table->id();

// Index តែមួយ
$table->string('slug')->index();

// Unique Index
$table->string('email')->unique();

// Composite Index (Index លើច្រើន columns)
$table->index(['user_id', 'category_id']);

// Full Text Index
$table->fullText('content');
```

---

## ៩. Common Migration Patterns

### ៩.១. បន្ថែម Column ថ្មី (Add Column)

```bash
php artisan make:migration add_views_count_to_blogs_table
```

```php
public function up(): void
{
    Schema::table('blogs', function (Blueprint $table) {
        $table->integer('views_count')->default(0)->after('status');
    });
}

public function down(): void
{
    Schema::table('blogs', function (Blueprint $table) {
        $table->dropColumn('views_count');
    });
}
```

### ៩.២. លុប Column (Drop Column)

```bash
php artisan make:migration remove_excerpt_from_blogs_table
```

```php
public function up(): void
{
    Schema::table('blogs', function (Blueprint $table) {
        $table->dropColumn('excerpt');
    });
}

public function down(): void
{
    Schema::table('blogs', function (Blueprint $table) {
        $table->text('excerpt')->nullable()->after('slug');
    });
}
```

### ៩.៣. ប្តូរប្រភេទ Column (Modify Column)

```bash
php artisan make:migration change_description_type_in_categories_table
```

```php
public function up(): void
{
    Schema::table('categories', function (Blueprint $table) {
        $table->longText('description')->nullable()->change();
    });
}

public function down(): void
{
    Schema::table('categories', function (Blueprint $table) {
        $table->text('description')->nullable()->change();
    });
}
```

### ៩.៤. ប្តូរឈ្មោះ Column (Rename Column)

```bash
php artisan make:migration rename_views_count_to_views_in_blogs_table
```

```php
public function up(): void
{
    Schema::table('blogs', function (Blueprint $table) {
        $table->renameColumn('views_count', 'views');
    });
}

public function down(): void
{
    Schema::table('blogs', function (Blueprint $table) {
        $table->renameColumn('views', 'views_count');
    });
}
```

---

## ១០. ចំណាំសំខាន់ៗ

### ✅ សេចក្តីណែនាំល្អៗ (Best Practices)

1. **តាមដាន Naming Conventions:**
   - Table names: множина, lowercase, snake_case (`blogs`, `categories`)
   - Column names: lowercase, snake_case (`created_at`, `user_id`)
   - Foreign keys: `{table_singular}_id` (`user_id`, `category_id`)

2. **ប្រើ Timestamps:**
   ```php
   $table->timestamps(); // created_at, updated_at
   ```

3. **ប្រើ Foreign Keys:**
   ```php
   $table->foreignId('user_id')->constrained()->onDelete('cascade');
   ```

4. **ដាក់ Indexes លើ Columns ដែលស្វែងរកញឹកញាប់:**
   ```php
   $table->string('slug')->unique()->index();
   $table->string('email')->unique();
   ```

5. **សរសេរ `down()` Method ត្រឹមត្រូវ:**
   ```php
   public function down(): void
   {
       Schema::dropIfExists('blogs'); // Undo up()
   }
   ```

6. **ប្រើ `nullable()` សម្រាប់ Optional Fields:**
   ```php
   $table->string('featured_image')->nullable();
   ```

### ⚠️ កំហុសញឹកញាប់

1. **ភ្លេចដាក់ Foreign Key Constraint:**
   ```php
   // ខុស
   $table->unsignedBigInteger('category_id');

   // ត្រូវ
   $table->foreignId('category_id')->constrained();
   ```

2. **លំដាប់ Migration ខុស:**
   - បង្កើត `categories` មុន `blogs` (ព្រោះ blogs ចង់បាន categories)
   - Foreign Key ត្រូវចង្អុលទៅតារាងដែលមានរួចហើយ

3. **ភ្លេច Run Migration:**
   ```bash
   php artisan migrate
   ```

4. **ប្រើ `migrate:fresh` លើ Production:**
   ⚠️ **NEVER** ប្រើលើ Production! វានឹងលុបទិន្នន័យទាំងអស់។

---

## ១១. សង្ខេប (Summary)

🎯 **អ្វីដែលយើងបានរៀន:**

1. **Database Basics** - Tables, Columns, Rows, Data Types
2. **Migrations** - ការបង្កើត និងគ្រប់គ្រងរចនាសម្ព័ន្ធ Database
3. **Relationships** - Foreign Keys, One-to-Many
4. **Migration Commands** - migrate, rollback, refresh, fresh
5. **Seeders** - បញ្ចូលទិន្នន័យសាកល្បង

🎓 **រចនាសម្ព័ន្ធ Database ដែលយើងបានបង្កើត:**

```
Database: database.sqlite
├── users (Laravel default)
│   ├── id
│   ├── name
│   ├── email
│   └── password
│
├── categories (NEW)
│   ├── id
│   ├── name
│   ├── slug
│   ├── description
│   └── timestamps
│
└── blogs (NEW)
    ├── id
    ├── user_id          → FK to users
    ├── category_id      → FK to categories
    ├── title
    ├── slug
    ├── excerpt
    ├── content
    ├── featured_image
    ├── status
    ├── views_count
    ├── published_at
    └── timestamps
```

🚀 **ជំហានបន្ទាប់:**

នៅក្នុងជំពូកទី ៦ យើងនឹង៖
- រៀន Eloquent ORM
- បង្កើត Models សម្រាប់ Categories និង Blogs
- Query ទិន្នន័យពី Database
- បង្កើត Relationships រវាង Models
- បង្ហាញទិន្នន័យពិតៗលើទំព័រ

---

💪 **លំហាត់ការងារ (Homework):**

1. បង្កើតតារាង `tags` (id, name, slug, timestamps)
2. បង្កើតតារាង `blog_tag` (Pivot table សម្រាប់ Many-to-Many)
   - blog_id (FK → blogs)
   - tag_id (FK → tags)
3. Run migrations និង seeders
4. បញ្ចូល Tags សាកល្បង៖ "PHP", "JavaScript", "CSS", "Database"
5. សាកល្បង `migrate:rollback` និង `migrate:refresh`
