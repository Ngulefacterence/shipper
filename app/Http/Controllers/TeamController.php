<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        return view('pages.team.index');
    }

    public function show(string $member): View
    {
        $view = "pages.team.{$member}";
        abort_unless(view()->exists($view), 404);

        return view($view);
    }
}

