<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SearchService;
use App\Models\TweetPost;
use App\Models\TweetUser;
use App\Http\Requests\SearchRequest;

class SearchController extends Controller
{
    public function __construct(protected SearchService $searchService) {}

    public function search(SearchRequest $request)
    {
        $search = $this->searchService->search($request->validated());

        return response()->json([
            'users' => $search['users'],
            'posts' => $search['posts'],
        ]);
    }
}
