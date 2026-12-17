<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TweetService;
use App\Http\Requests\CreateTweetRequest;
use App\Models\TweetPost;
use App\Models\TweetUser;

class TweetController extends Controller
{
    public function __construct(protected TweetService $tweetService) {}

    public function index()
    {
        return view('dashboard');
    }

    // Get All Tweets or Get User Tweets
    public function getAllTweets(Request $request)
    {   
        $tweets = $this->tweetService->getAllTweets($request->all());

        return response()->json([
            'message' => 'Tweets retrieved successfully!',
            'code'    => 200,
            'tweets'  => $tweets
        ], 200);
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:10'],
        ]);

        $term = trim($validated['q'] ?? '');
        $limit = (int) ($validated['limit'] ?? 5);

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

        return response()->json([
            'users' => $users,
            'posts' => $posts,
        ]);
    }

    public function getPostDetailsComments(int $post_id)
    {
        $post_details = $this->tweetService->getPostDetailsComments($post_id);
        // return $post_details;
        return view('post_details', ['post_details' => $post_details]);
    }

    // Insert or Update
    public function createOrUpdateTweet(CreateTweetRequest $request)
    {
        $tweet = $this->tweetService->createOrUpdateTweet($request->validated(), $request->file('post_image'));

        if (!$tweet) {
            return response()->json([
                'message' => 'Failed to create tweet.',
                'code'    => 500
            ], 500);
        }

        return response()->json([
            'message' => 'Tweet created successfully!',
            'code'    => 200,
            'tweet'   => $tweet
        ], 200);
    }

    // Hide or Delete
    public function hideOrDeleteTweet(Request $request)
    {
        $tweet = $this->tweetService->hideOrDeleteTweet($request->all());

        if (!$tweet) {
            return response()->json([
                'message' => 'Failed to hide/delete tweet.',
                'code'    => 500
            ], 500);
        }

        return response()->json([
            'message'       => 'Tweet hided/deleted successfully!',
            'code'          => 200,
            'affected_rows' => $tweet
        ], 200);
    }
}
