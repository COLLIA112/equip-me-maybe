<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CheckpointApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_request_without_a_token_gets_401(): void
    {
        $this->getJson('/api/equipment')->assertUnauthorized();
        $this->getJson('/api/equipment/EQ-NOPE/authorization')->assertUnauthorized();
    }

    public function test_valid_token_without_the_right_ability_gets_403(): void
    {
        Sanctum::actingAs(User::factory()->securityAuditor()->create(), ['something:else']);

        $this->getJson('/api/reservations/active')->assertForbidden();
    }

    public function test_invalid_code_returns_a_stable_404_without_debug_fields(): void
    {
        config(['app.debug' => true]);
        Sanctum::actingAs(User::factory()->securityAuditor()->create(), ['checkpoint:verify']);

        $this->get('/api/equipment/EQ-DOESNOTEXIST/authorization')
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

        $this->getJson('/api/equipment/EQ-TEST0001/authorization')
            ->assertOk()
            ->assertJsonStructure(['data' => [
                'equipment' => ['id', 'code', 'name', 'status'],
                'authorized', 'borrower', 'returns_at',
            ]])
            ->assertJsonPath('data.authorized', true)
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

    public function test_only_auditors_can_log_in_for_a_token(): void
    {
        $auditor = User::factory()->securityAuditor()->create();
        $student = User::factory()->student()->create();

        $this->postJson('/api/login', ['email' => $auditor->email, 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['token', 'abilities']);

        $this->postJson('/api/login', ['email' => $student->email, 'password' => 'password'])
            ->assertUnprocessable();
    }

    public function test_malformed_login_is_distinct_from_missing_credentials(): void
    {
        $this->call('POST', '/api/login', [], [], [], ['CONTENT_TYPE' => 'application/json'], '{"email":')
            ->assertBadRequest()->assertExactJson(['message' => 'Malformed JSON body.']);
        $this->postJson('/api/login', [])->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_case_insensitive_auditor_login_reports_the_enforced_deadline(): void
    {
        $this->freezeSecond();
        config(['sanctum.expiration' => 15]);
        User::factory()->securityAuditor()->create(['email' => 'Gate@Equip.Test']);
        $response = $this->postJson('/api/login', ['email' => 'gate@EQUIP.TEST', 'password' => 'password'])
            ->assertOk()->assertJsonPath('expires_at', now()->addMinutes(15)->toIso8601String());
        $headers = ['Authorization' => 'Bearer '.$response->json('token')];
        $this->travel(14)->minutes();
        $this->getJson('/api/equipment', $headers)->assertOk();
        $this->app['auth']->forgetGuards();
        $this->travel(1)->minutes();
        $this->getJson('/api/equipment', $headers)->assertUnauthorized();
    }

    public function test_legacy_mixed_case_labels_and_invalid_inventory_filters(): void
    {
        $item = Equipment::factory()->create(['qr_code' => 'EQ-Legacy9']);
        Sanctum::actingAs(User::factory()->securityAuditor()->create(), ['checkpoint:verify']);
        $this->getJson('/api/equipment/eq-legacy9/authorization')->assertOk()->assertJsonPath('data.equipment.id', $item->id);
        foreach (['lab_id' => 0, 'status' => 'reservd', 'page' => 'banana'] as $field => $value) {
            $this->getJson('/api/equipment?'.http_build_query([$field => $value]))
                ->assertUnprocessable()->assertJsonValidationErrors($field);
        }
        $this->getJson('/api/equipment?lab_id=999999')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_active_checkout_pages_have_stable_order_including_tied_due_times(): void
    {
        $ids = Reservation::factory()->checkedOut()->count(21)->create(['ends_at' => now()->addHour()])->modelKeys();
        Sanctum::actingAs(User::factory()->securityAuditor()->create(), ['checkpoint:verify']);
        $first = $this->getJson('/api/reservations/active')->assertOk()->assertJsonPath('meta.total', 21)
            ->assertJsonCount(20, 'data')->json();
        $second = $this->getJson($first['links']['next'])->assertOk()->assertJsonPath('links.next', null)->json('data');
        $this->assertSame($ids, array_column([...$first['data'], ...$second], 'id'));
        $this->getJson('/api/reservations/active?page=0')->assertUnprocessable()->assertJsonValidationErrors('page');
    }
}
