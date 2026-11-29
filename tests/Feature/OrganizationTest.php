<?php

use App\Models\Organization;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->agent()->create());
});

test('organizations can be listed', function () {
    Organization::create(['name' => 'Acme']);

    $this->get(route('organizations.index'))
        ->assertOk()
        ->assertSee('Acme');
});

test('an organization can be created', function () {
    $this->post(route('organizations.store'), [
        'name' => 'Acme',
        'share_tickets' => true,
    ])->assertRedirect(route('organizations.index'));

    $this->assertDatabaseHas('organizations', [
        'name' => 'Acme',
        'share_tickets' => true,
    ]);
});

test('organization names must be unique', function () {
    Organization::create(['name' => 'Acme']);

    $this->post(route('organizations.store'), ['name' => 'Acme'])
        ->assertSessionHasErrors('name');
});

test('an organization can be updated', function () {
    $organization = Organization::create(['name' => 'Acme']);

    $this->put(route('organizations.update', $organization), [
        'name' => 'Globex',
        'share_tickets' => true,
    ])->assertRedirect(route('organizations.index'));

    $this->assertDatabaseHas('organizations', [
        'id' => $organization->id,
        'name' => 'Globex',
        'share_tickets' => true,
    ]);
});

test('an organization can be deleted', function () {
    $organization = Organization::create(['name' => 'Acme']);

    $this->delete(route('organizations.destroy', $organization))
        ->assertRedirect(route('organizations.index'));

    $this->assertDatabaseMissing('organizations', ['id' => $organization->id]);
});
