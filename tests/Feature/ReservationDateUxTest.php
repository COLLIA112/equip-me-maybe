<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\User;
use App\Support\ScheduleTime;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ReservationDateUxTest extends TestCase
{
    use RefreshDatabase;

    public static function roles(): array
    {
        return [['student', true], ['faculty', true], ['labManager', false], ['departmentHead', false], ['securityAuditor', false]];
    }

    #[DataProvider('roles')]
    public function test_only_borrowers_can_open_the_date_picker(string $role, bool $allowed): void
    {
        $user = User::factory()->{$role}()->create();
        $item = Equipment::factory()->create();
        $response = $this->actingAs($user)->get(route('reservations.create', $item));

        if (! $allowed) {
            $response->assertForbidden();
            return;
        }

        $response->assertOk()->assertSee('data-reservation-dates', false)
            ->assertSee('min="', false)->assertSee('data-booked-windows', false)
            ->assertSee('Reservation times are checked again when you submit.');
    }

    public function test_reservation_form_preserves_old_dates_and_names_both_dates_for_cross_day_bookings(): void
    {
        $item = Equipment::factory()->create();
        $start = now()->addDays(4)->startOfDay()->setTime(15, 30);
        $end = $start->copy()->addHours(2);
        Reservation::factory()->for($item)->approved()->create(['starts_at' => $start, 'ends_at' => $end]);
        $oldStart = ScheduleTime::localNow()->addDays(6)->format('Y-m-d\TH:i');
        $oldEnd = ScheduleTime::localNow()->addDays(6)->addHours(3)->format('Y-m-d\TH:i');

        $this->actingAs(User::factory()->student()->create())
            ->withSession(['_old_input' => ['starts_at' => $oldStart, 'ends_at' => $oldEnd]])
            ->get(route('reservations.create', $item))->assertOk()
            ->assertSee('value="'.$oldStart.'"', false)->assertSee('value="'.$oldEnd.'"', false)
            ->assertSee(ScheduleTime::toLocal($start)->format('M j, Y g:i A'))->assertSee(ScheduleTime::toLocal($end)->format('M j, Y g:i A'));
    }

    #[DataProvider('roles')]
    public function test_invalid_dates_cannot_bypass_server_validation_for_any_role(string $role, bool $allowed): void
    {
        $item = Equipment::factory()->create();
        $user = User::factory()->{$role}()->create();
        $response = $this->actingAs($user)->post(route('reservations.store', $item), [
            'starts_at' => now()->subDay()->toDateTimeString(),
            'ends_at' => 'invalid-end-date',
        ]);

        if ($allowed) {
            $response->assertSessionHasErrors(['starts_at', 'ends_at']);
        } else {
            $response->assertForbidden();
        }
        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_cross_day_overlap_message_contains_the_conflicting_full_window(): void
    {
        $item = Equipment::factory()->create();
        $start = now()->addDays(4)->setTime(23, 0);
        $end = $start->copy()->addHours(2);
        Reservation::factory()->for($item)->approved()->create(['starts_at' => $start, 'ends_at' => $end]);

        $response = $this->actingAs(User::factory()->faculty()->create())->post(route('reservations.store', $item), [
            'starts_at' => ScheduleTime::toLocal($start)->addMinutes(30)->toDateTimeString(),
            'ends_at' => ScheduleTime::toLocal($end)->addHour()->toDateTimeString(),
        ]);
        $response->assertSessionHasErrors(['starts_at' => 'This item is already booked from '.ScheduleTime::toLocal($start)->format('M j, Y g:i A').' to '.ScheduleTime::toLocal($end)->format('M j, Y g:i A').'.']);
        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_manila_reservation_input_is_saved_as_utc_and_displayed_in_manila(): void
    {
        $this->travelTo(CarbonImmutable::parse('2030-07-14 00:00:00', 'UTC'));
        $item = Equipment::factory()->create();
        $student = User::factory()->student()->create();

        $this->actingAs($student)->post(route('reservations.store', $item), [
            'starts_at' => '2030-07-15T10:15',
            'ends_at' => '2030-07-15T11:15',
        ])->assertSessionHasNoErrors();

        $reservation = Reservation::sole();
        $this->assertSame('2030-07-15 02:15:00', $reservation->starts_at->toDateTimeString());
        $this->assertSame('2030-07-15 03:15:00', $reservation->ends_at->toDateTimeString());
        $this->actingAs($student)->get(route('reservations.show', $reservation))->assertOk()
            ->assertSee('Jul 15, 2030 10:15 AM');
    }

    public function test_reserve_again_prefills_a_manila_local_datetime(): void
    {
        $this->travelTo(CarbonImmutable::parse('2030-07-14 00:00:00', 'UTC'));
        $item = Equipment::factory()->create();
        $student = User::factory()->student()->create();
        $reservation = Reservation::factory()->for($item)->for($student, 'user')->returned()->create([
            'starts_at' => '2030-07-10 02:15:00',
            'ends_at' => '2030-07-10 03:15:00',
        ]);
        $prefillStart = ScheduleTime::localNow()->addDay()->startOfHour();

        $this->actingAs($student)->get(route('reservations.again', $reservation))->assertOk()
            ->assertSee('value="'.$prefillStart->format('Y-m-d\TH:i').'"', false);
    }
}
