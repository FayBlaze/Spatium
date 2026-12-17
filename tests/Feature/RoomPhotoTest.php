<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Building;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoomPhotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
        $this->seed();
        $this->actingAs(Admin::where('peran', 'super')->firstOrFail(), 'admin');
    }

    private function data(): array
    {
        return [
            'nama' => 'Lab Foto', 'jenis' => 'kelas', 'kapasitas' => 30,
            'status' => 'tersedia', 'buildings_id' => Building::firstOrFail()->id,
        ];
    }

    private function png(): UploadedFile
    {
        // A single pixel PNG keeps this test independent of GD.
        return UploadedFile::fake()->createWithContent('lab.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        ));
    }

    private function createRoom(): Room
    {
        $this->post(route('admin.rooms.store'), $this->data() + ['foto' => $this->png()])
            ->assertSessionHasNoErrors()->assertSessionHas('success');
        $room = Room::where('nama', 'Lab Foto')->firstOrFail();
        Storage::disk('public')->assertExists($room->foto);

        return $room;
    }

    public function test_upload_keep_replace_and_remove_photo(): void
    {
        $room = $this->createRoom();
        $url = route('admin.rooms.update', $room);
        $old = $room->foto;
        $this->get(route('admin.rooms.edit', $room))->assertOk()->assertSee($room->foto_url);
        $this->get(route('admin.rooms.index'))->assertOk()->assertSee($room->foto_url);
        $this->get('/')->assertOk()->assertSee($room->foto_url);
        $this->get(route('public.rooms.show', $room))->assertOk()->assertSee($room->foto_url);
        $this->put($url, $this->data())->assertSessionHas('success');
        $this->assertSame($old, $room->refresh()->foto);

        $this->put($url, $this->data() + ['foto' => $this->png()])->assertSessionHas('success');
        $new = $room->refresh()->foto;
        $this->assertNotSame($old, $new);
        Storage::disk('public')->assertExists($new)->assertMissing($old);

        $this->put($url, $this->data() + ['hapus_foto' => '1'])->assertSessionHas('success');
        $this->assertNull($room->refresh()->foto);
        Storage::disk('public')->assertMissing($new);
    }

    public function test_invalid_replacements_leave_original_intact(): void
    {
        $room = $this->createRoom();
        $old = $room->foto;
        foreach ([
            ['foto' => UploadedFile::fake()->create('invalid.txt', 1, 'text/plain')],
            ['foto' => $this->png()->size(2049)],
            ['foto' => $this->png(), 'hapus_foto' => '1'],
        ] as $invalid) {
            $this->put(route('admin.rooms.update', $room), $this->data() + $invalid)
                ->assertSessionHasErrors('foto');
            $this->assertSame($old, $room->refresh()->foto);
            Storage::disk('public')->assertExists($old);
        }
    }

    public function test_failed_storage_preserves_original(): void
    {
        $room = $this->createRoom();
        $old = $room->foto;
        $png = $this->png();
        $file = new class($png->getPathname(), 'lab.png', 'image/png', null, true) extends UploadedFile {
            public function store($path = '', $options = []): string|false
            {
                return false;
            }
        };
        $this->put(route('admin.rooms.update', $room), $this->data() + ['foto' => $file])
            ->assertSessionHasErrors('foto');
        $this->assertSame($old, $room->refresh()->foto);
        Storage::disk('public')->assertExists($old);
    }
}
