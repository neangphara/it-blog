<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::view('/', 'welcome')->name('home');
Volt::route('/blogs', 'pages.blogs')->name('blogs');
Volt::route('/blogs/{blog:slug}', 'pages.blog-show')->name('blog.show');
Volt::route('/todo-list', 'todo-list')->name('todo-list');

// ទំព័រដែលត្រូវចូលប្រើប្រាស់មុន
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('admin')->name('dashboard');
    // My Favorites (សម្រាប់ User ធម្មតា)
    Volt::route('/my-favorites', 'pages.my-favorites')->name('my-favorites');
});

// Blog Management
Route::middleware(['auth','admin'])->prefix('blogs')->name('blogs.')->group(function () {
    // រាយអត្ថបទទាំងអស់
    Volt::route('/blogs/manage', 'blogs.manage')->name('manage');
    // បង្កើតអត្ថបទថ្មី
    Volt::route('/blogs/create', 'blogs.create')->name('create');
    // កែសម្រួលអត្ថបទថ្មី
    Volt::route('/{blog}/edit', 'blogs.edit')->name('edit');
});

require __DIR__.'/settings.php';
