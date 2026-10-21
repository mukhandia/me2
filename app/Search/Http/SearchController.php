<?php

namespace App\Search\Http;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Search\GlobalSearch;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request, GlobalSearch $search): View
    {
        $term = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', 'all');
        $types = GlobalSearch::types();

        if (! array_key_exists($type, $types)) {
            $type = 'all';
        }

        $user = $request->user();

        return view('search.index', [
            'term' => $term,
            'type' => $type,
            'types' => $types,
            'results' => mb_strlen($term) >= 2
                ? $search->search($term, $type, $user instanceof User ? $user : null)
                : collect(),
        ]);
    }
}
