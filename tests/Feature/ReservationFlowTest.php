<?php

namespace Tests\Feature;

use App\Exceptions\SlotAlreadyReservedException;
use App\Models\Reservation;
use App\Models\Resource;
use App\Models\TimeSlot;
use App\Models\User;
use App\Services\ReservationService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReservationFlowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_create_a_reservation(): void
    {
        $slot = $this->slot();

        $this->post(route('reservations.store'), [
            'candidate_name' => 'Ana Torres',
            'slot_id' => $slot->id,
        ])->assertRedirect(route('login'));
    }

    public function test_user_can_reserve_an_available_slot_and_get_a_receipt(): void
    {
        Storage::fake('s3');

        $user = User::factory()->create();
        $slot = $this->slot();

        $response = $this->actingAs($user)->post(route('reservations.store'), [
            'candidate_name' => 'Ana Torres',
            'slot_id' => $slot->id,
        ]);

        $reservation = Reservation::sole();

        $response
            ->assertRedirect(route('reservations.show', $reservation))
            ->assertSessionHas('status');

        $this->assertSame('Ana Torres', $reservation->candidate_name);
        $this->assertSame($user->id, $reservation->user_id);
        $this->assertSame($slot->id, $reservation->active_slot_id);
        $this->assertTrue($reservation->isActive());
        $this->assertMatchesRegularExpression('/^RES-\d{8}-[A-Z0-9]{6}$/', $reservation->folio);
        Storage::disk('s3')->assertExists($reservation->receipt_key);

        $this->actingAs($user)->get(route('reservations.show', $reservation))
            ->assertOk()
            ->assertSee($reservation->folio)
            ->assertSee('Descargar comprobante');
    }

    public function test_second_user_cannot_take_the_same_active_slot(): void
    {
        Storage::fake('s3');

        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();
        $slot = $this->slot();

        $this->actingAs($firstUser)->post(route('reservations.store'), [
            'candidate_name' => 'Ana Torres',
            'slot_id' => $slot->id,
        ])->assertSessionDoesntHaveErrors();

        $this->actingAs($secondUser)->post(route('reservations.store'), [
            'candidate_name' => 'Luis Ramírez',
            'slot_id' => $slot->id,
        ])->assertSessionHasErrors(['slot_id']);

        $this->assertDatabaseCount('reservations', 1);
        $this->assertSame(1, Reservation::where('active_slot_id', $slot->id)->count());
    }

    public function test_service_rejects_a_duplicate_even_if_validation_is_bypassed(): void
    {
        Storage::fake('s3');

        $service = app(ReservationService::class);
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();
        $slot = $this->slot();

        $service->create([
            'candidate_name' => 'Ana Torres',
            'user_id' => $firstUser->id,
            'slot_id' => $slot->id,
        ]);

        try {
            $service->create([
                'candidate_name' => 'Luis Ramírez',
                'user_id' => $secondUser->id,
                'slot_id' => $slot->id,
            ]);
            $this->fail('La segunda reserva activa debería haber sido rechazada.');
        } catch (SlotAlreadyReservedException $exception) {
            $this->assertStringContainsString('ya tienen una reserva activa', $exception->getMessage());
        }

        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_cancelling_a_reservation_frees_the_slot_for_another_user(): void
    {
        Storage::fake('s3');

        $service = app(ReservationService::class);
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();
        $slot = $this->slot();

        $reservation = $service->create([
            'candidate_name' => 'Ana Torres',
            'user_id' => $firstUser->id,
            'slot_id' => $slot->id,
        ]);

        $this->actingAs($firstUser)
            ->post(route('reservations.cancel', $reservation))
            ->assertRedirect();

        $reservation->refresh();

        $this->assertSame(Reservation::STATUS_CANCELLED, $reservation->status);
        $this->assertNull($reservation->active_slot_id);
        $this->assertNotNull($reservation->cancelled_at);
        $this->assertNull($slot->fresh()->activeReservation);

        $newReservation = $service->create([
            'candidate_name' => 'Luis Ramírez',
            'user_id' => $secondUser->id,
            'slot_id' => $slot->id,
        ]);

        $this->assertTrue($newReservation->isActive());
        $this->assertSame($slot->id, $newReservation->active_slot_id);
        $this->assertDatabaseCount('reservations', 2);
    }

    public function test_admin_can_filter_reservations_and_regular_users_are_forbidden(): void
    {
        Storage::fake('s3');

        $this->get(route('admin.reservations.index'))->assertRedirect(route('login'));

        $admin = User::factory()->create();
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        $regularUser = User::factory()->create();
        $slot = $this->slot();

        $reservation = app(ReservationService::class)->create([
            'candidate_name' => 'Ana Torres',
            'user_id' => $regularUser->id,
            'slot_id' => $slot->id,
        ]);

        $this->actingAs($admin)->get(route('admin.reservations.index', [
            'status' => Reservation::STATUS_ACTIVE,
            'resource_id' => $reservation->resource_id,
        ]))->assertOk()->assertSee($reservation->folio);

        $this->actingAs($admin)->get(route('admin.reservations.index', [
            'status' => Reservation::STATUS_CANCELLED,
        ]))->assertOk()->assertDontSee($reservation->folio);

        $this->actingAs($regularUser)->get(route('admin.reservations.index'))->assertForbidden();
    }

    public function test_dashboard_only_lists_the_authenticated_users_reservations(): void
    {
        Storage::fake('s3');

        $service = app(ReservationService::class);
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownReservation = $service->create([
            'candidate_name' => 'Ana Torres',
            'user_id' => $user->id,
            'slot_id' => $this->slot()->id,
        ]);
        $otherReservation = $service->create([
            'candidate_name' => 'Luis Ramírez',
            'user_id' => $otherUser->id,
            'slot_id' => $this->slot()->id,
        ]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee($ownReservation->folio)
            ->assertDontSee($otherReservation->folio);
    }

    public function test_my_reservations_page_renders_details_in_a_drawer(): void
    {
        Storage::fake('s3');

        $user = User::factory()->create();

        $reservation = app(ReservationService::class)->create([
            'candidate_name' => 'Ana Torres',
            'user_id' => $user->id,
            'slot_id' => $this->slot()->id,
        ]);
        $this->actingAs($user)->get(route('reservations.mine'))
            ->assertOk()
            ->assertSee('role="dialog"', false)
            ->assertSee('reservationDrawer', false)
            ->assertSee('cancelUrl', false)
            ->assertSee('Detalles')
            ->assertSee('Ana Torres')
            ->assertDontSee('href="'.route('reservations.show', $reservation).'"', false);
    }

    private function slot(): TimeSlot
    {
        $this->freezeTime();

        $resource = Resource::factory()->create(['name' => 'Sala de pruebas']);

        return TimeSlot::factory()->create([
            'resource_id' => $resource->id,
            'date' => today()->addDay()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);
    }
}
