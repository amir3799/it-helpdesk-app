<?php

use App\Models\Organization;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $this->get(route('profile.show'))
        ->assertRedirect(route('login'));
});

test('users see their account information and organization', function () {
    $organization = Organization::create(['name' => 'Acme Corp', 'share_tickets' => true]);
    $user = User::factory()->create([
        'name' => 'Profile User',
        'email' => 'profile-user@example.com',
        'organization_id' => $organization->id,
    ]);

    $this->actingAs($user)
        ->get(route('profile.show'))
        ->assertOk()
        ->assertSee('Profile User')
        ->assertSee($user->email)
        ->assertSee($user->role->name)
        ->assertSee('Acme Corp');
});
