<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PostCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_post()
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum');
        $payload = [
            'title' => 'Test Post',
            'content' => 'This is the body of the test post.',
        ];

        $response = $this->postJson('/api/posts', $payload);

        $response->assertStatus(201)
                 ->assertJsonFragment(['title' => 'Test Post']);

        $this->assertDatabaseHas('posts', [
            'title' => 'Test Post',
            'user_id' => $user->id,
        ]);
    }
}