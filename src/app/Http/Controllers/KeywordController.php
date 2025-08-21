<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keyword;

class KeywordController extends Controller {
    public function search(Request $request) {
        $term = $request->query('term', '');
        return Keyword::where('name', 'ilike', "%{$term}%")
            ->limit(10)
            ->pluck('name');
    }

    public function updateKeywords(Request $request) {
        $request->validate([
            'keywords' => 'array|max:10',
            'keywords.*' => 'string|max:50',
        ]);

        $keywords = collect($request->keywords)->map(function ($name) {
            return \App\Models\Keyword::firstOrCreate(['name' => $name])->id;
        });

        auth()->user()->keywords()->sync($keywords);

        return response()->json(['success' => true]);
    }
}
