<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Price;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home', ['categories' => Category::published()->get()]);
    }

    public function price(): View
    {
        $groups = Price::orderBy('sort_order')->orderBy('id')->get()->groupBy('group');

        return view('price', ['groups' => $groups]);
    }

    public function contacts(): View
    {
        return view('contacts');
    }
}
