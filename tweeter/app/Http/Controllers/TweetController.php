<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TweetService;
use App\Http\Requests\CreateTweetRequest;
use Illuminate\Support\Facades\Auth;

class TweetController extends Controller
{
    public function __construct(protected TweetService $tweetService) {}

    public function index()
    {   
        if (Auth::check()) {
            return view('dashboard');
        } else {
            // Session was destroyed or user is not logged in
            return view('login');
        }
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

    public function getPostDetailsComments(int $post_id)
    {
        $post_details = $this->tweetService->getPostDetailsComments($post_id);
        return view(
            'post_details', ['post_details' => $post_details]);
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
