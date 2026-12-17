<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Building;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpatiumFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_hides_admin_navigation(): void
    {
        $this->withoutVite();
        $this->get('/')->assertOk()->assertSee('Spatium')
            ->assertDontSee('/admin/login')->assertDontSee('/admin/dashboard');
        $this->get('/admin/login')->assertOk();
    }

    public function test_admin_creation_and_validation_feedback(): void
    {
        $this->withoutVite();
        $admin = Admin::create([
            'nama' => 'Penguji', 'email' => 'owner@example.test',
            'password' => bin2hex(random_bytes(12)), 'peran' => 'super',
        ]);
        $building = Building::create(['nama' => 'Gedung Uji']);
        $password = bin2hex(random_bytes(12));
        $data = [
            'nama' => 'Admin Uji', 'email' => 'staff@example.test',
            'password' => $password, 'password_confirmation' => $password,
            'peran' => 'biasa', 'buildings_id' => $building->id,
        ];

        $this->actingAs($admin, 'admin')->followingRedirects()
            ->post(route('admin.admins.store'), $data)
            ->assertOk()->assertSee('Akun admin berhasil ditambahkan.');
        $this->assertDatabaseHas('admins', ['email' => $data['email'], 'buildings_id' => $building->id]);

        $this->from(route('admin.admins.create'))->followingRedirects()
            ->post(route('admin.admins.store'), $data)
            ->assertOk()->assertSee('Email ini sudah digunakan oleh akun admin lain.');
        $this->assertDatabaseCount('admins', 2);
    }
}
