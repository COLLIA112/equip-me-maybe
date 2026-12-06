<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CheckpointApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_request_without_a_token_gets_401(): void
    {
        $this->get('/api/equipment')->assertUnauthorized()->assertExactJson(['message' => 'Unauthenticated.']);
        $this->getJson('/api/equipment/EQ-NOPE/authorization')->assertUnauthorized();
        $this->getJson('/api/reservations/active', ['Authorization' => 'Bearer invalid-token'])->assertUnauthorized();
        $this->deleteJson('/api/logout')->assertUnauthorized();
    }

    public function test_web_identity_does_not_replace_a_bearer_token(): void
    {
        $this->actingAs(User::factory()->securityAuditor()->create(), 'web');

        $this->getJson('/api/reservations/active')->assertUnauthorized();
        $this->deleteJson('/api/logout')->assertUnauthorized();
    }

    public function test_valid_token_without_the_right_ability_gets_403(): void
    {
        config(['app.debug' => true]);
        $token = User::factory()->securityAuditor()->create()->createToken('limited', ['something:else']);

        $this->get('/api/reservations/active', ['Authorization' => 'Bearer '.$token->plainTextToken])
            ->assertForbidden()->assertExactJson(['message' => 'Invalid ability provided.']);
    }

    public function test_nonauditor_token_cannot_use_the_checkpoint_ability_or_discover_equipment(): void
    {
        $token = User::factory()->student()->create()->createToken('non-auditor', ['checkpoint:verify']);

        $this->getJson('/api/equipment/EQ-NOPE/authorization', ['Authorization' => 'Bearer '.$token->plainTextToken])
            ->assertForbidden();
    }

    public function test_invalid_code_returns_a_stable_404_without_debug_fields(): void
    {
        config(['app.debug' => true]);
        Sanctum::actingAs(User::factory()->securityAuditor()->create(), ['checkpoint:verify']);

        $this->get('/api/equipment/EQ-DOESNOTEXIST/authorization')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Equipment not found.']);
        $this->get('/api/equipment/not-an-equipment-code/authorization')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Equipment not found.']);
    }

    public function test_missing_code_does_not_bypass_the_ability_check(): void
    {
        Sanctum::actingAs(User::factory()->securityAuditor()->create(), ['different:ability']);
        $this->getJson('/api/equipment/EQ-DOESNOTEXIST/authorization')->assertForbidden();
    }

    public function test_authorization_endpoint_reports_the_active_checkout(): void
    {
        $item = Equipment::factory()->withActiveReservation()->create(['qr_code' => 'EQ-TEST0001']);
        Sanctum::actingAs(User::factory()->securityAuditor()->create(), ['checkpoint:verify']);

        $this->getJson('/api/equipment/%20eq-test0001%20/authorization')
            ->assertOk()
            ->assertJsonStructure(['data' => [
                'equipment' => ['id', 'code', 'name', 'status'],
                'authorized', 'borrower', 'returns_at',
            ]])
            ->assertJsonPath('data.authorized', true)
            ->assertJsonPath('data.equipment.code', 'EQ-TEST0001')
            ->assertJsonPath('data.equipment.id', $item->id);
    }

    public function test_item_that_is_not_checked_out_is_not_authorized(): void
    {
        Equipment::factory()->create(['qr_code' => 'EQ-FREE0001']);
        Sanctum::actingAs(User::factory()->securityAuditor()->create(), ['checkpoint:verify']);

        $this->getJson('/api/equipment/EQ-FREE0001/authorization')
            ->assertOk()
            ->assertJsonPath('data.authorized', false)
            ->assertJsonPath('data.borrower', null);
    }

    public function test_equipment_list_and_active_reservations_match_the_expected_structure(): void
    {
        Equipment::factory()->count(3)->create();
        Equipment::factory()->withActiveReservation()->create();
        Sanctum::actingAs(User::factory()->securityAuditor()->create(), ['checkpoint:verify']);

        $this->getJson('/api/equipment')
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => ['id', 'code', 'name', 'serial_number', 'status', 'status_label']]]);

        $this->getJson('/api/reservations/active')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure(['data' => ['*' => ['id', 'status', 'starts_at', 'ends_at', 'borrower', 'equipment' => ['id', 'name']]]]);
    }

    public function test_active_checkouts_paginate_by_due_time_then_id_and_keep_overdue_items(): void
    {
        $this->freezeSecond();
        $overdue = Reservation::factory()->checkedOut()->create([
            'starts_at' => now()->subHours(3),
            'ends_at' => now()->subHour(),
            'handed_over_at' => now()->subHours(2),
        ]);
        $current = Reservation::factory()->count(22)->activeCheckout()->create();
        Reservation::factory()->approved()->create();
        Reservation::factory()->returned()->create();
        Sanctum::actingAs(User::factory()->securityAuditor()->create(), ['checkpoint:verify']);

        $first = $this->getJson('/api/reservations/active')
            ->assertOk()->assertJsonCount(20, 'data')
            ->assertJsonPath('meta.per_page', 20)->assertJsonPath('meta.total', 23)
            ->assertJsonPath('meta.current_page', 1)->assertJsonPath('meta.last_page', 2);
        $second = $this->getJson($first->json('links.next'))
            ->assertOk()->assertJsonCount(3, 'data')
            ->assertJsonPath('meta.current_page', 2)->assertJsonPath('links.next', null);

        $this->assertSame([$overdue->id, ...$current->modelKeys()], [
            ...array_column($first->json('data'), 'id'), ...array_column($second->json('data'), 'id'),
        ]);

        $this->getJson('/api/equipment/'.$overdue->equipment->qr_code.'/authorization')
            ->assertOk()->assertJsonPath('data.authorized', false)
            ->assertJsonPath('data.borrower', $overdue->user->name)
            ->assertJsonPath('data.returns_at', $overdue->ends_at->toIso8601String());
    }

    public function test_equipment_pagination_preserves_filters_and_pagination_inputs_are_validated(): void
    {
        $matching = Equipment::factory()->count(21)->create(['name' => 'Same item name']);
        Equipment::factory()->underRepair()->create(['name' => 'A different status']);
        Sanctum::actingAs(User::factory()->securityAuditor()->create(), ['checkpoint:verify']);

        $first = $this->getJson('/api/equipment?status=available')->assertOk()->assertJsonCount(20, 'data');
        $this->assertStringContainsString('status=available', $first->json('links.next'));
        $this->getJson($first->json('links.next'))->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $matching->last()->id);

        $this->get('/api/equipment?status=bogus&lab_id[]=1')->assertUnprocessable()->assertJsonValidationErrors(['status', 'lab_id']);
        $this->get('/api/reservations/active?page=0')->assertUnprocessable()->assertJsonValidationErrors('page');
        $this->get('/api/reservations/active?page[]=1')->assertUnprocessable()->assertJsonValidationErrors('page');
    }

    public function test_only_auditors_can_log_in_for_a_token(): void
    {
        $auditor = User::factory()->securityAuditor()->create();
        $student = User::factory()->student()->create();

        $this->postJson('/api/login', ['email' => $auditor->email, 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['token', 'abilities'])
            ->assertJsonPath('abilities', ['checkpoint:verify']);

        $this->postJson('/api/login', ['email' => $student->email, 'password' => 'password'])
            ->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->postJson('/api/login', ['email' => $auditor->email, 'password' => 'wrong'])
            ->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_logout_revokes_only_the_presented_bearer_token(): void
    {
        $auditor = User::factory()->securityAuditor()->create();
        $login = ['email' => $auditor->email, 'password' => 'password'];
        $first = $this->postJson('/api/login', $login + ['device_name' => 'First'])->assertOk()->json('token');
        $second = $this->postJson('/api/login', $login + ['device_name' => 'Second'])->assertOk()->json('token');

        $this->getJson('/api/equipment', ['Authorization' => 'Bearer '.$first])->assertOk();
        Auth::forgetGuards();
        $this->deleteJson('/api/logout', [], ['Authorization' => 'Bearer '.$first])
            ->assertOk()->assertExactJson(['message' => 'Token revoked.']);
        Auth::forgetGuards();
        $this->getJson('/api/equipment', ['Authorization' => 'Bearer '.$first])->assertUnauthorized();
        $this->getJson('/api/equipment', ['Authorization' => 'Bearer '.$second])->assertOk();
    }
}
