<?php

namespace Tests\Feature;

use App\Models\TweetPost;
use App\Models\TweetUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LiveSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_returns_matching_users_and_active_posts_within_the_requested_limit(): void
    {
        $matchingUser = $this->createUser('Searchable', 'Person');
        $this->createUser('Searchable', 'Another');
        TweetPost::create([
            'user_id' => $matchingUser->user_id,
            'post_text' => 'A searchable post',
            'status' => 1,
            'created_at' => now()->subMinute(),
        ]);
        TweetPost::create([
            'user_id' => $matchingUser->user_id,
            'post_text' => 'Another searchable post',
            'status' => 1,
            'created_at' => now(),
        ]);
        TweetPost::create([
            'user_id' => $matchingUser->user_id,
            'post_text' => 'Hidden searchable post',
            'status' => 0,
        ]);

        $this->actingAs($matchingUser)
            ->getJson(route('search', ['q' => 'searchable', 'limit' => 1]))
            ->assertOk()
            ->assertJsonCount(1, 'users')
            ->assertJsonCount(1, 'posts')
            ->assertJsonPath('users.0.firstname', 'Searchable')
            ->assertJsonMissing(['post_text' => 'Hidden searchable post']);
    }

    public function test_search_does_not_query_for_an_empty_term(): void
    {
        $this->actingAs($this->createUser('Search', 'User'))
            ->getJson(route('search', ['q' => '  ']))
            ->assertOk()
            ->assertExactJson(['users' => [], 'posts' => []]);
    }

    private function createUser(string $firstname, string $lastname): TweetUser
    {
        static $counter = 0;
        $counter++;

        return TweetUser::create([
            'email' => "search{$counter}@example.com",
            'password' => Hash::make('password'),
            'firstname' => $firstname,
            'lastname' => $lastname,
            'user_type' => 1,
        ]);
    }
}
