# 📝 IT Blog Platform

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4.x-4E56A6?style=for-the-badge&logo=livewire&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind-4.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-3-003B57?style=for-the-badge&logo=sqlite&logoColor=white)

**A modern, feature-rich blog platform built with Laravel 13, Livewire 4, and Flux UI**

[Features](#-features) • [Demo](#-demo) • [Installation](#-installation) • [Tech Stack](#-tech-stack) • [Documentation](#-documentation)

</div>

---

## 📖 About

IT Blog is a full-featured blogging platform designed for technical writers and content creators. Built with modern PHP stack, it offers a seamless writing experience with a powerful rich-text editor, comprehensive user management, and a beautiful, responsive interface.

### ✨ Highlights

- 🚀 **Lightning Fast** - Built with Livewire 4 for reactive, SPA-like experience
- 🎨 **Beautiful UI** - Crafted with Flux UI components and Tailwind CSS v4
- 📱 **Fully Responsive** - Works perfectly on desktop, tablet, and mobile
- 🔐 **Secure** - Laravel Fortify with 2FA support
- ✍️ **Rich Editor** - Tiptap WYSIWYG editor with formatting tools
- 🎯 **SEO Optimized** - Built-in SEO features for better discoverability

---

## 🎯 Features

### 👤 User Management

- ✅ User registration and authentication
- ✅ Two-Factor Authentication (2FA)
- ✅ Password reset and recovery
- ✅ Profile management
- ✅ Role-based access control (Admin, Author, User)

### 📝 Content Management

- ✅ Create, edit, and delete blog posts
- ✅ Rich text editor with Tiptap (Bold, Italic, Headings, Lists, Links)
- ✅ Draft and publish system
- ✅ Featured image upload
- ✅ Category management
- ✅ Automatic excerpt generation
- ✅ Reading time calculation
- ✅ View counter

### 🎨 User Interface

- ✅ Beautiful, modern design
- ✅ Dark mode ready
- ✅ Responsive layouts
- ✅ Smooth animations and transitions
- ✅ Loading states and skeletons
- ✅ Toast notifications

### 👥 User Features

- ✅ Browse published blogs
- ✅ Filter by categories
- ✅ Bookmark favorite articles
- ✅ Reading history
- ✅ Responsive reading experience

### 📊 Admin Dashboard

- ✅ Blog statistics
- ✅ View analytics
- ✅ Content management
- ✅ Category management
- ✅ User management (coming soon)

---

## 🛠️ Tech Stack

### Backend

- **[Laravel 13](https://laravel.com)** - PHP Framework
- **[Laravel Fortify](https://laravel.com/docs/fortify)** - Authentication
- **[Livewire 4](https://livewire.laravel.com)** - Full-stack Framework
- **[SQLite](https://sqlite.org)** - Database

### Frontend

- **[Livewire Flux](https://flux.laravel.com)** - UI Components
- **[Tailwind CSS v4](https://tailwindcss.com)** - Styling
- **[Alpine.js](https://alpinejs.dev)** - JavaScript Framework
- **[Tiptap](https://tiptap.dev)** - Rich Text Editor
- **[@tailwindcss/typography](https://tailwindcss.com/docs/typography-plugin)** - Prose Styling

### Development Tools

- **[Pest 4](https://pestphp.com)** - Testing Framework
- **[Laravel Pint](https://laravel.com/docs/pint)** - Code Style
- **[Laravel Pail](https://laravel.com/docs/pail)** - Log Viewer
- **[Vite](https://vitejs.dev)** - Frontend Build Tool

---

## 🚀 Installation

### Prerequisites

- PHP 8.4 or higher
- Composer
- Node.js 18+ and NPM
- SQLite

### Quick Start

1. **Clone the repository**

    ```bash
    git clone https://github.com/neangphara/it-blog.git
    cd it-blog
    ```

2. **Install dependencies**

    ```bash
    composer install
    npm install
    ```

3. **Environment setup**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Database setup**

    ```bash
    touch database/database.sqlite
    php artisan migrate --seed
    ```

5. **Build assets**

    ```bash
    npm run build
    ```

6. **Start development server**

    ```bash
    composer run dev
    ```

    Or start services individually:

    ```bash
    php artisan serve
    npm run dev
    php artisan queue:work
    ```

7. **Access the application**
    ```
    http://localhost:8000
    ```

### Default Credentials

After seeding, you can login with:

- **Email:** admin@example.com
- **Password:** password

---

## 📁 Project Structure

```
it-blog/
├── app/
│   ├── Actions/          # Fortify actions
│   ├── Concerns/         # Reusable traits
│   ├── Http/
│   │   └── Livewire/     # Livewire components
│   ├── Models/           # Eloquent models
│   └── View/             # View composers
├── database/
│   ├── migrations/       # Database migrations
│   ├── seeders/          # Database seeders
│   └── factories/        # Model factories
├── resources/
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript
│   │   └── components/   # JS components (Tiptap)
│   └── views/            # Blade templates
│       ├── components/   # Blade components
│       ├── layouts/      # Layout templates
│       ├── livewire/     # Livewire views
│       └── pages/        # Page templates
├── routes/
│   ├── web.php          # Web routes
│   └── settings.php     # Settings routes
├── tests/               # Pest tests
└── public/              # Public assets
```

---

## 🎨 Architecture

### Livewire Single-File Components (SFC)

This project uses Livewire's SFC pattern where components are anonymous classes defined directly in Blade files:

```php
<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Dashboard')] class extends Component
{
    public function render()
    {
        return view('livewire.dashboard');
    }
}; ?>

<div>
    <!-- Component template -->
</div>
```

### Key Patterns

- **Emoji Prefix Naming** - Livewire pages use `⚡` prefix (e.g., `⚡dashboard.blade.php`)
- **Route Helpers** - `Route::livewire()` for registering Livewire pages
- **Computed Properties** - `#[Computed]` attribute for cached properties
- **Validation Concerns** - Reusable validation rules in `app/Concerns/`

---

## 🧪 Testing

Run the test suite:

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage

# Run specific test
php artisan test --filter=BlogTest

# Run tests in parallel
php artisan test --parallel
```

Run code style checks:

```bash
# Check code style
composer run lint:check

# Fix code style
composer run lint
```

---

## 📚 Documentation

### Creating a Blog Post

1. Navigate to `/blogs/create`
2. Fill in the title, content, and select a category
3. (Optional) Upload a featured image
4. (Optional) Add an excerpt
5. Choose to save as draft or publish immediately

### Using the Rich Text Editor

The Tiptap editor supports:

- **Bold** (Ctrl/Cmd + B)
- _Italic_ (Ctrl/Cmd + I)
- Headings (H1, H2, H3)
- Bullet and numbered lists
- Links
- Code blocks
- Blockquotes

### Category Management

Admins can manage categories at `/categories`:

- Create new categories
- Edit existing categories
- Delete unused categories
- Assign colors for visual distinction

---

## 🔒 Security

- ✅ CSRF protection on all forms
- ✅ SQL injection prevention via Eloquent ORM
- ✅ XSS protection with HTML Purifier
- ✅ Password hashing with bcrypt
- ✅ Two-factor authentication
- ✅ Rate limiting on authentication routes
- ✅ Secure session management

---

## 🚀 Deployment

### Production Checklist

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure proper database (MySQL/PostgreSQL)
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Run `npm run build`
- [ ] Configure queue worker
- [ ] Setup SSL certificate
- [ ] Configure proper file permissions

### Recommended Hosting

- **[Laravel Forge](https://forge.laravel.com)** - Automated deployment
- **[DigitalOcean](https://digitalocean.com)** - VPS hosting
- **[AWS](https://aws.amazon.com)** - Cloud hosting
- **[Ploi](https://ploi.io)** - Server management

---

## 🛣️ Roadmap

### Coming Soon

- [ ] Comments system
- [ ] Tags and tag filtering
- [ ] Full-text search
- [ ] Email notifications
- [ ] Social sharing
- [ ] User following system
- [ ] Newsletter subscription
- [ ] Advanced analytics
- [ ] Multi-language support
- [ ] REST API

See [Next_implements.md](Next_implements.md) for detailed feature roadmap.

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

### Development Process

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Code Style

This project follows the [Laravel coding standards](https://laravel.com/docs/contributions#coding-style). Run `composer run lint` before committing.

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

---

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP Framework for Web Artisans
- [Livewire](https://livewire.laravel.com) - A full-stack framework for Laravel
- [Flux UI](https://flux.laravel.com) - Beautiful UI components for Livewire
- [Tailwind CSS](https://tailwindcss.com) - A utility-first CSS framework
- [Tiptap](https://tiptap.dev) - The headless editor framework
- [Pest](https://pestphp.com) - An elegant PHP testing framework

---

## 📞 Support

If you encounter any issues or have questions:

- 📧 Email: neangphara@gmail.com
- 🐛 [Open an issue](https://github.com/neangphara/it-blog/issues)
- 💬 [Discussions](https://github.com/neangphara/it-blog/discussions)

---

## ⭐ Show Your Support

If you found this project helpful, please give it a ⭐️!

---

<div align="center">

**Built with ❤️ using Laravel & Livewire**

[Website](https://neangphara.com) • [Report Bug](https://github.com/neangphara/it-blog/issues) • [Request Feature](https://github.com/neangphara/it-blog/issues)

</div>
