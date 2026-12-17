<?php

namespace App\Services;

use App\Models\TweetUser;
use App\Models\TweetPost;

class SearchService extends BaseService
{

    protected int $post_id;
    protected int $user_id;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function search($request)
    {
        $term = trim($request['q'] ?? '');
        $limit = (int) ($request['limit'] ?? 5);

        if ($term === '') {
            return response()->json(['users' => [], 'posts' => []]);
        }

        $pattern = '%' . $term . '%';

        $users = TweetUser::query()
            ->select(['user_id', 'firstname', 'lastname', 'profile'])
            ->where(function ($query) use ($pattern) {
                $query->where('firstname', 'like', $pattern)
                    ->orWhere('lastname', 'like', $pattern);
            })
            ->orderBy('firstname')
            ->limit($limit)
            ->get();

        $posts = TweetPost::query()
            ->select(['post_id', 'user_id', 'post_text'])
            ->with('user:user_id,firstname,lastname')
            ->where('status', 1)
            ->where('post_text', 'like', $pattern)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        return [
            'users' => $users,
            'posts' => $posts,
        ];
    }
}
