<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(int $page = 1): View
    {
        $view = $page <= 1 ? 'pages.blogs.index' : "pages.blogs.page-{$page}";
        abort_unless(view()->exists($view), 404);

        return view($view);
    }

    public function category(string $slug, int $page = 1): View
    {
        $view = $page <= 1
            ? "pages.archives.category-{$slug}"
            : "pages.archives.category-{$slug}-page-{$page}";
        abort_unless(view()->exists($view), 404);

        return view($view);
    }

    public function author(string $author, int $page = 1): View
    {
        $view = $page <= 1
            ? "pages.archives.author-{$author}"
            : "pages.archives.author-{$author}-page-{$page}";
        abort_unless(view()->exists($view), 404);

        return view($view);
    }

    public function show(string $slug): View
    {
        $view = "pages.blogs.posts.{$slug}";
        abort_unless(view()->exists($view), 404);

        return view($view);
    }
}

