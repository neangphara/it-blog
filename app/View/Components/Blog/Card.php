<?php

namespace App\View\Components\Blog;

use Illuminate\View\Component;

class Card extends Component
{
    public $title;
    public $excerpt;
    public $category;
    public $date;
    public $url;
    public $image;

    public function __construct(
        $title,
        $excerpt,
        $category = 'Laravel',
        $date = null,
        $url = '#',
        $image = null
    ) {
        $this->title = $title;
        $this->excerpt = $excerpt;
        $this->category = $category;
        $this->date = $date ?? now()->format('M d, Y');
        $this->url = $url;
        $this->image = $image;
    }

    public function render()
    {
        return view('components.blog.card');
    }
}