<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Borrowing;
use App\Models\Building;
use App\Models\Patron;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo(today()->setTime(10, 0));
        $this->seed();
        $this->actingAs(Admin::where('peran', 'super')->firstOrFail(), 'admin');
    }

    private function kelas(): array
    {
        return [
            'jenis' => 'kelas', 'patrons_id' => Patron::firstOrFail()->id,
            'rooms_id' => Room::where('nama', 'Kelas C102')->firstOrFail()->id,
            'tanggal' => today()->toDateString(), 'keperluan' => 'Rapat uji',
            'jam_mulai' => '11:00', 'jam_selesai' => '12:00',
        ];
    }

    public function test_invalid_dates_and_times_are_rejected(): void
    {
        $url = route('admin.borrowings.store');
        $this->post($url, ['tanggal' => today()->subDay()->toDateString()] + $this->kelas())
            ->assertSessionHasErrors('tanggal');
        $this->post($url, ['jam_mulai' => '09:59'] + $this->kelas())
            ->assertSessionHasErrors('jam_mulai');
        $this->post($url, ['jam_selesai' => '11:00'] + $this->kelas())
            ->assertSessionHasErrors('jam_selesai');
        $this->post($url, [
            'jenis' => 'aula', 'rooms_id' => Room::where('nama', 'Aula A')->firstOrFail()->id,
            'patrons_id' => Patron::firstOrFail()->id, 'keperluan' => 'Seminar',
            'tanggal_mulai' => today()->subDay()->toDateString(), 'tanggal_selesai' => today()->toDateString(),
        ])->assertSessionHasErrors('tanggal_mulai');
        $this->assertDatabaseCount('borrowings', 5);
    }

    public function test_overlap_is_blocked_and_adjacent_class_is_allowed(): void
    {
        $url = route('admin.borrowings.store');
        $this->post($url, $this->kelas())->assertSessionHas('success');
        $this->post($url, ['jam_mulai' => '11:30', 'jam_selesai' => '12:30'] + $this->kelas())
            ->assertSessionHas('error');
        $this->assertDatabaseCount('borrowings', 6);
        $this->post($url, ['jam_mulai' => '12:00', 'jam_selesai' => '13:00'] + $this->kelas())
            ->assertSessionHas('success');
        $this->assertDatabaseCount('borrowings', 7);
    }

    public function test_pending_hall_blocks_overlap_until_cancelled(): void
    {
        $booking = Borrowing::where('keperluan', '[DEMO] Seminar teknologi')->firstOrFail();
        $detail = $booking->details->first();
        $day = $detail->tanggal_selesai->toDateString();
        $data = [
            'jenis' => 'aula', 'rooms_id' => $detail->rooms_id, 'patrons_id' => $booking->patrons_id,
            'tanggal_mulai' => $day, 'tanggal_selesai' => $day, 'keperluan' => 'Seminar kedua',
        ];
        $this->post(route('admin.borrowings.store'), $data)->assertSessionHas('error');
        $this->delete(route('admin.borrowings.destroy', $booking))->assertSessionHas('success');
        $this->assertSoftDeleted($booking);
        $this->assertSoftDeleted($detail);
        $this->post(route('admin.borrowings.store'), $data)->assertSessionHas('success');
    }

    public function test_ended_history_survives_room_removal(): void
    {
        $room = Room::where('nama', 'Kelas C101')->firstOrFail();
        $booking = $room->borrowingDetails()->firstOrFail()->borrowing;
        $this->delete(route('admin.borrowings.destroy', $booking))->assertSessionHas('error');
        $this->delete(route('admin.rooms.destroy', $room))->assertSessionHas('success');
        $this->assertSoftDeleted($room);
        $this->get(route('admin.borrowings.index'))->assertOk()->assertSee('Kelas C101');
        $this->get(route('admin.dashboard'))->assertOk()->assertViewHas('stats',
            fn ($stats) => $stats['active_borrowings'] === 3 && $stats['pending_validations'] === 1);
    }

    public function test_building_staff_cannot_modify_other_buildings(): void
    {
        $building = Building::where('kode', 'GDA')->firstOrFail();
        $staff = Admin::create([
            'nama' => 'Petugas', 'email' => 'staff-a@example.test', 'password' => bin2hex(random_bytes(16)),
            'peran' => 'biasa', 'buildings_id' => $building->id,
        ]);
        $this->actingAs($staff, 'admin');
        $this->get(route('admin.dashboard'))->assertOk()->assertViewHas('stats',
            fn ($stats) => $stats['total_rooms'] === 3 && $stats['pending_validations'] === 1);
        $this->post(route('admin.borrowings.store'), $this->kelas())->assertSessionHasErrors('rooms_id');
        $room = Room::where('nama', 'Aula B')->firstOrFail();
        $other = $room->borrowingDetails()->firstOrFail();
        $this->delete(route('admin.rooms.destroy', $room))->assertForbidden();
        $this->get(route('admin.borrowings.show', $other->borrowings_id))->assertForbidden();
        $this->delete(route('admin.borrowings.destroy', $other->borrowings_id))->assertForbidden();
        $this->patch(route('admin.borrowings.validate', [$other->borrowings_id, $other->id]))->assertForbidden();
    }

    public function test_room_with_pending_booking_cannot_be_removed_or_closed(): void
    {
        $room = Room::where('nama', 'Aula A')->firstOrFail();
        $this->delete(route('admin.rooms.destroy', $room))->assertSessionHas('error');
        $this->put(route('admin.rooms.update', $room), [
            'status' => 'maintenance', 'jenis' => 'aula', 'nama' => $room->nama,
            'kapasitas' => 50, 'buildings_id' => $room->buildings_id,
        ])->assertSessionHas('error');
        $this->assertDatabaseHas('rooms', ['id' => $room->id, 'status' => 'tersedia', 'deleted_at' => null]);
    }

    public function test_patron_and_building_crud(): void
    {
        $data = ['uid' => 'TEST-99', 'nama' => 'Uji', 'instansi' => 'TI', 'no_hp' => '080000000001'];
        $this->post(route('admin.patrons.store'), $data)->assertSessionHas('success');
        $patron = Patron::where('uid', $data['uid'])->firstOrFail();
        $this->put(route('admin.patrons.update', $patron), ['nama' => 'Baru'] + $data)->assertSessionHas('success');
        $this->get(route('admin.patrons.index'))->assertOk()->assertSee('Baru');
        $this->delete(route('admin.patrons.destroy', $patron))->assertSessionHas('success');
        $this->assertDatabaseMissing('patrons', ['id' => $patron->id]);
        $this->post(route('admin.buildings.store'), ['nama' => 'Gedung Uji', 'kode' => 'TEST'])->assertSessionHas('success');
        $building = Building::where('kode', 'TEST')->firstOrFail();
        $this->put(route('admin.buildings.update', $building), ['nama' => 'Gedung D'])->assertSessionHas('success');
        $this->get(route('admin.buildings.index'))->assertOk()->assertSee('Gedung D');
        $this->delete(route('admin.buildings.destroy', $building))->assertSessionHas('success');
    }

    public function test_admin_and_room_crud_and_building_in_use(): void
    {
        $building = Building::create(['nama' => 'Area Baru']);
        $password = bin2hex(random_bytes(12));
        $account = [
            'nama' => 'Staf', 'email' => 'uji@example.test', 'peran' => 'biasa',
            'buildings_id' => $building->id,
        ];
        $this->post(route('admin.admins.store'), $account + [
            'password' => $password, 'password_confirmation' => $password,
        ])->assertSessionHas('success');
        $staff = Admin::where('email', $account['email'])->firstOrFail();
        $this->delete(route('admin.buildings.destroy', $building))->assertSessionHas('error');
        $this->put(route('admin.admins.update', $staff), ['nama' => 'Petugas Baru'] + $account)
            ->assertSessionHas('success');
        $this->get(route('admin.admins.index'))->assertOk()->assertSee('Petugas Baru');
        $this->delete(route('admin.admins.destroy', $staff))->assertSessionHas('success');
        $this->assertDatabaseMissing('admins', ['id' => $staff->id]);

        $data = [
            'nama' => 'Lab Baru', 'jenis' => 'kelas', 'kapasitas' => 24,
            'status' => 'tersedia', 'buildings_id' => $building->id,
        ];
        $this->post(route('admin.rooms.store'), $data)->assertSessionHas('success');
        $room = Room::where('nama', 'Lab Baru')->firstOrFail();
        $this->put(route('admin.rooms.update', $room), ['nama' => 'Lab Utama'] + $data)
            ->assertSessionHas('success');
        $this->get(route('admin.rooms.index'))->assertOk()->assertSee('Lab Utama');
        $this->delete(route('admin.rooms.destroy', $room))->assertSessionHas('success');
        $this->assertSoftDeleted($room);
    }

    public function test_class_ends_exactly_on_the_hour_and_catalog_uses_current_time(): void
    {
        $this->post(route('admin.borrowings.store'), $this->kelas())->assertSessionHas('success');
        $room = Room::findOrFail($this->kelas()['rooms_id']);
        $this->travelTo(today()->setTime(11, 59));
        $this->get(route('public.rooms.show', $room))->assertOk()
            ->assertViewHas('availability', fn ($state) => ! $state['available']);
        $this->travelTo(today()->setTime(12, 0));
        $this->get(route('public.rooms.show', $room))->assertOk()
            ->assertViewHas('availability', fn ($state) => $state['available']);
        $this->assertFalse($room->borrowingDetails()->upcoming()->exists());
    }
}
