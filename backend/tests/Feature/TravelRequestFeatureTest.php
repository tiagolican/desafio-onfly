<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\TravelRequest;
use App\Enums\UserRole;
use App\Enums\TravelRequestStatus;

class TravelRequestFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_travel_request()
    {
        $user = User::factory()->create(['role' => UserRole::USER]);

        $response = $this->actingAs($user)->postJson('/api/travel-requests', [
            'destination' => 'Paris',
            'departure_date' => now()->addDays(5)->format('Y-m-d'),
            'return_date' => now()->addDays(10)->format('Y-m-d'),
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.destination', 'Paris')
                 ->assertJsonPath('data.status', 'requested')
                 ->assertJsonPath('data.requester_name', $user->name);

        $this->assertDatabaseHas('travel_requests', [
            'destination' => 'Paris',
            'user_id' => $user->id,
            'status' => 'requested',
        ]);
    }

    public function test_user_cannot_access_others_travel_request()
    {
        $user1 = User::factory()->create(['role' => UserRole::USER]);
        $user2 = User::factory()->create(['role' => UserRole::USER]);

        $travelRequest = TravelRequest::factory()->create(['user_id' => $user1->id]);

        $response = $this->actingAs($user2)->getJson("/api/travel-requests/{$travelRequest->id}");

        $response->assertStatus(403);
    }

    public function test_admin_can_approve_travel_request()
    {
        $user = User::factory()->create(['role' => UserRole::USER]);
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);

        $travelRequest = TravelRequest::factory()->create(['user_id' => $user->id, 'status' => TravelRequestStatus::REQUESTED]);

        $response = $this->actingAs($admin)->patchJson("/api/travel-requests/{$travelRequest->id}/status", [
            'status' => 'approved',
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.status', 'approved')
                 ->assertJsonPath('data.approver.id', $admin->id);

        $this->assertDatabaseHas('travel_requests', [
            'id' => $travelRequest->id,
            'status' => 'approved',
            'approved_by_user_id' => $admin->id,
        ]);
    }

    public function test_user_cannot_approve_travel_request()
    {
        $user = User::factory()->create(['role' => UserRole::USER]);

        $travelRequest = TravelRequest::factory()->create(['user_id' => $user->id, 'status' => TravelRequestStatus::REQUESTED]);

        $response = $this->actingAs($user)->patchJson("/api/travel-requests/{$travelRequest->id}/status", [
            'status' => 'approved',
        ]);

        $response->assertStatus(500); // Exceção levantada pelo Service
    }

    public function test_cannot_cancel_approved_request()
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);

        $travelRequest = TravelRequest::factory()->create([
            'status' => TravelRequestStatus::APPROVED,
            'approved_by_user_id' => $admin->id,
            'approved_at' => now(),
        ]);

        $response = $this->actingAs($admin)->patchJson("/api/travel-requests/{$travelRequest->id}/status", [
            'status' => 'canceled',
        ]);

        $response->assertStatus(500); // Because InvalidArgumentException is thrown by service and not caught, or 4xx depending on how exception is handled. In Laravel without specific exception handler it returns 500 for unhandled Domain exceptions.
    }
}
