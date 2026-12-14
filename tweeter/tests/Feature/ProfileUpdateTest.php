<?php

namespace Tests\Feature;

use App\Models\TweetUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_profile_details_and_picture_without_changing_email(): void
    {
        Storage::fake('public');
        $user = $this->createTweetUser();

        $response = $this->actingAs($user)->post(route('profile.update'), [
            'email' => 'changed@example.com',
            'firstname' => 'Updated',
            'lastname' => 'Name',
            'profile_picture' => UploadedFile::fake()->create('avatar.png', 100, 'image/png'),
        ]);

        $user->refresh();

        $response->assertRedirect(route('profile.show', ['user_id' => $user->user_id]));
        $this->assertSame('original@example.com', $user->email);
        $this->assertSame('Updated', $user->firstname);
        $this->assertSame('Name', $user->lastname);
        $this->assertNotNull($user->profile_picture);
        Storage::disk('public')->assertExists($user->profile_picture);
    }

    public function test_user_can_remove_their_profile_picture(): void
    {
        Storage::fake('public');
        $user = $this->createTweetUser();
        $user->profile_picture = 'profile-pictures/avatar.png';
        $user->save();
        Storage::disk('public')->put($user->profile_picture, 'image contents');

        $response = $this->actingAs($user)->post(route('profile.update'), [
            'firstname' => $user->firstname,
            'lastname' => $user->lastname,
            'remove_profile_picture' => '1',
        ]);

        $user->refresh();

        $response->assertRedirect(route('profile.show', ['user_id' => $user->user_id]));
        $this->assertNull($user->profile_picture);
        Storage::disk('public')->assertMissing('profile-pictures/avatar.png');
    }

    public function test_profile_editing_requires_authentication(): void
    {
        $response = $this->post(route('profile.update'), [
            'firstname' => 'Updated',
            'lastname' => 'Name',
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_profile_owner_can_open_the_edit_form_with_email_locked(): void
    {
        $user = $this->createTweetUser();

        $response = $this->actingAs($user)->get(route('profile.show', ['user_id' => $user->user_id]));

        $response->assertOk()
            ->assertSee('Edit profile')
            ->assertSee('type="email" value="original@example.com" readonly disabled', false);
    }

    private function createTweetUser(): TweetUser
    {
        return TweetUser::create([
            'email' => 'original@example.com',
            'password' => Hash::make('password'),
            'firstname' => 'Original',
            'lastname' => 'Name',
            'user_type' => 1,
        ]);
    }
}
