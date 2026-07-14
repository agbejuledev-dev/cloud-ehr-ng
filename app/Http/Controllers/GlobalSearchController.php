<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Reporting\GlobalSearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GlobalSearchController extends Controller
{
    public function __invoke(Request $request, GlobalSearchService $search): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'min:2', 'max:100'],
        ]);
        $query = trim((string) ($validated['q'] ?? ''));

        return view('search.index', [
            'query' => $query,
            'groups' => $query === '' ? [] : $search->search($request->user(), $query),
        ]);
    }
}
