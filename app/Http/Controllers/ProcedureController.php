<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;

class ProcedureController extends Controller
{
    public function show(Category $category): View
    {
        abort_unless($category->is_published, 404);

        $procedures = $category->procedures()->where('is_published', true)->get();

        return view('procedures.show', compact('category', 'procedures'));
    }
}
