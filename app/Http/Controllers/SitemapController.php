<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([route('home'), route('price'), route('contacts')])
            ->map(fn ($loc) => ['loc' => $loc, 'lastmod' => null]);

        $urls = $urls->concat(Category::published()->get()->map(fn (Category $c) => [
            'loc' => route('procedures.show', $c),
            'lastmod' => $c->updated_at?->toAtomString(),
        ]));

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
