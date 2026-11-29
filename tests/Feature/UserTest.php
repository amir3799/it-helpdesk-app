<?php

use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->admin()->create());
});

test('users can be listed', function () {
    User::factory()->create(['name' => 'Visible User']);

    $this->get(route('users.index'))
        ->assertOk()
        ->assertSee('Visible User');
});

test('a user can be created', function () {
    $organization = Organization::create(['name' => 'Acme']);

    $this->post(route('users.store'), [
        'name' => 'New User',
        'email' => 'new.user@example.com',
        'password' => 'password123',
        'role' => UserRole::Agent->value,
        'organization_id' => $organization->id,
    ])->assertRedirect(route('users.index'));

    $this->assertDatabaseHas('users', [
        'email' => 'new.user@example.com',
        'role' => UserRole::Agent->value,
        'organization_id' => $organization->id,
    ]);
});

test('user email addresses must be unique', function () {
    $existingUser = User::factory()->create();

    $this->post(route('users.store'), [
        'name' => 'Duplicate User',
        'email' => $existingUser->email,
        'password' => 'password123',
        'role' => UserRole::Customer->value,
    ])->assertSessionHasErrors('email');
});

test('a user can be updated without changing the password', function () {
    $user = User::factory()->create();
    $originalPassword = $user->password;

    $this->put(route('users.update', $user), [
        'name' => 'Renamed User',
        'email' => $user->email,
        'role' => UserRole::Supervisor->value,
    ])->assertRedirect(route('users.index'));

    expect($user->fresh()->name)->toBe('Renamed User')
        ->and($user->fresh()->role)->toBe(UserRole::Supervisor)
        ->and($user->fresh()->password)->toBe($originalPassword);
});

test('a user can be deleted', function () {
    $user = User::factory()->create();

    $this->delete(route('users.destroy', $user))
        ->assertRedirect(route('users.index'));

    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});

test('an admin cannot delete their own account', function () {
    $admin = auth()->user();

    $this->delete(route('users.destroy', $admin))
        ->assertRedirect(route('users.index'));

    $this->assertDatabaseHas('users', ['id' => $admin->id]);
});
