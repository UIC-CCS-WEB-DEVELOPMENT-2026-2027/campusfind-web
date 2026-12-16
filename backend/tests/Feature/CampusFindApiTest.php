<?php

namespace Tests\Feature;

use App\Models\ContactRequest;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CampusFindApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_persists_a_hashed_user_and_returns_the_account(): void
    {
        $response = $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/register', [
                'name' => 'Taylor Student',
                'email' => 'Taylor@example.com',
                'password' => 'correct-horse',
                'password_confirmation' => 'correct-horse',
            ]);

        $response->assertCreated()
            ->assertJsonPath('user.email', 'taylor@example.com')
            ->assertJsonPath('user.name', 'Taylor Student');

        $user = User::where('email', 'taylor@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('correct-horse', $user->password));
        $this->assertDatabaseHas('users', ['email' => 'taylor@example.com']);
    }

    public function test_login_authenticates_an_existing_database_account(): void
    {
        User::factory()->create([
            'email' => 'student@example.com',
            'password' => 'correct-horse',
        ]);

        $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/login', [
                'email' => 'STUDENT@example.com',
                'password' => 'correct-horse',
            ])
            ->assertOk()
            ->assertJsonPath('user.email', 'student@example.com');
    }

    public function test_authenticated_report_creation_is_saved_and_publicly_listed(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/reports', [
            'type' => 'Lost',
            'name' => 'Blue backpack',
            'category' => 'Personal Belongings',
            'location' => 'Library',
            'occurred_at' => now()->toIso8601String(),
            'description' => 'Blue backpack with a distinctive patch.',
        ])->assertCreated()
            ->assertJsonPath('data.name', 'Blue backpack')
            ->assertJsonPath('data.ownerId', $user->id)
            ->assertJsonMissingPath('data.ownerEmail');

        $this->assertDatabaseHas('reports', [
            'user_id' => $user->id,
            'name' => 'Blue backpack',
            'status' => 'In review',
            'is_listed' => true,
        ]);

        $this->getJson('/api/reports')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Blue backpack');
    }

    public function test_users_cannot_edit_another_users_report(): void
    {
        $owner = User::factory()->create();
        $report = $this->createReport($owner);
        Sanctum::actingAs(User::factory()->create());

        $this->putJson("/api/reports/{$report->id}", [
            'type' => 'Lost',
            'name' => 'Changed by another user',
            'category' => 'Personal Belongings',
            'location' => 'Library',
            'occurred_at' => now()->toIso8601String(),
            'description' => 'This change must be rejected.',
        ])->assertForbidden();

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'name' => $report->name,
        ]);
    }

    public function test_owner_can_edit_delist_relist_and_delete_a_report(): void
    {
        $user = User::factory()->create();
        $report = $this->createReport($user);
        Sanctum::actingAs($user);

        $this->putJson("/api/reports/{$report->id}", [
            'type' => 'Lost',
            'name' => 'Updated notebook',
            'category' => 'School Supplies',
            'location' => 'Library',
            'occurred_at' => now()->toIso8601String(),
            'description' => 'The updated report description.',
        ])->assertOk()
            ->assertJsonPath('data.name', 'Updated notebook');

        $this->patchJson("/api/reports/{$report->id}/listing", [
            'is_listed' => false,
        ])->assertOk()
            ->assertJsonPath('data.status', 'Delisted')
            ->assertJsonPath('data.isListed', false);

        $this->getJson('/api/reports')->assertJsonMissing([
            'id' => (string) $report->id,
        ]);
        $this->getJson('/api/my/reports')
            ->assertOk()
            ->assertJsonPath('data.0.status', 'Delisted');

        $this->patchJson("/api/reports/{$report->id}/listing", [
            'is_listed' => true,
        ])->assertOk()
            ->assertJsonPath('data.status', 'In review');

        $this->deleteJson("/api/reports/{$report->id}")->assertNoContent();
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    public function test_found_reports_require_and_store_a_photo(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $fields = [
            'type' => 'Found',
            'name' => 'Found water bottle',
            'category' => 'Personal Belongings',
            'location' => 'Cafeteria',
            'occurred_at' => now()->toIso8601String(),
            'description' => 'A blue bottle left on a table.',
        ];

        $this->postJson('/api/reports', $fields)->assertUnprocessable();

        Storage::fake('public');
        $response = $this->post('/api/reports', [
            ...$fields,
            'photo' => UploadedFile::fake()->image('water-bottle.jpg'),
        ])->assertCreated();

        $report = Report::where('name', 'Found water bottle')->firstOrFail();
        $this->assertNotNull($report->photo_path);
        Storage::disk('public')->assertExists($report->photo_path);
        $this->assertSame(
            Storage::disk('public')->url($report->photo_path),
            $response->json('data.image'),
        );
    }

    public function test_contact_messages_and_outcomes_are_persisted(): void
    {
        $owner = User::factory()->create();
        $sender = User::factory()->create();
        $report = $this->createReport($owner);
        Sanctum::actingAs($sender);

        $response = $this->postJson("/api/reports/{$report->id}/contact-requests", [
            'message' => 'I found this item.',
        ])->assertCreated();

        $threadId = $response->json('data.id');
        $thread = ContactRequest::findOrFail($threadId);
        $this->assertDatabaseHas('contact_messages', [
            'contact_request_id' => $thread->id,
            'sender_id' => $sender->id,
            'message' => 'I found this item.',
        ]);

        Sanctum::actingAs(User::factory()->create());
        $this->postJson("/api/conversations/{$thread->id}/messages", [
            'message' => 'Unauthorized message.',
        ])->assertForbidden();

        Sanctum::actingAs($owner);
        $this->postJson("/api/conversations/{$thread->id}/messages", [
            'message' => 'Thank you for reaching out.',
        ])->assertOk()
            ->assertJsonCount(2, 'data.messages');

        $this->patchJson("/api/conversations/{$thread->id}/status", [
            'status' => 'Claimed',
        ])->assertOk();

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => 'Claimed',
            'is_listed' => true,
        ]);
        $this->assertDatabaseHas('contact_requests', [
            'id' => $thread->id,
            'status' => 'Claimed',
        ]);
    }

    private function createReport(User $owner): Report
    {
        return $owner->reports()->create([
            'type' => 'Lost',
            'name' => 'Black notebook',
            'category' => 'School Supplies',
            'location' => 'Main Building',
            'occurred_at' => now(),
            'description' => 'A black notebook with lined pages.',
            'status' => 'In review',
            'is_listed' => true,
        ]);
    }
}
