<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the role sidebar and profile dropdown to an authenticated admin', function (): void {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $this->actingAs($admin)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('RUANG ADMIN')
        ->assertSee('data-drawer-toggle="app-sidebar"', false)
        ->assertSee('data-dropdown-toggle="profile-dropdown"', false)
        ->assertSee($admin->name)
        ->assertSee($admin->email)
        ->assertSee('Profil Saya')
        ->assertSee('Logout');
});

it('keeps the public navigation actions available to guests', function (): void {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Masuk')
        ->assertSee('Daftar')
        ->assertDontSee('profile-dropdown');
});
