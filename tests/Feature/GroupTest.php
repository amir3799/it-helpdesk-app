<?php

use App\Models\Group;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->agent()->create());
});

test('groups can be listed', function () {
    Group::create(['name' => 'Support']);

    $this->get(route('groups.index'))
        ->assertOk()
        ->assertSee('Support');
});

test('a group can be created', function () {
    $this->post(route('groups.store'), ['name' => 'Support'])
        ->assertRedirect(route('groups.index'));

    $this->assertDatabaseHas('groups', ['name' => 'Support']);
});

test('group names must be unique', function () {
    Group::create(['name' => 'Support']);

    $this->post(route('groups.store'), ['name' => 'Support'])
        ->assertSessionHasErrors('name');
});

test('a group can be updated', function () {
    $group = Group::create(['name' => 'Support']);

    $this->put(route('groups.update', $group), ['name' => 'Billing'])
        ->assertRedirect(route('groups.index'));

    $this->assertDatabaseHas('groups', ['id' => $group->id, 'name' => 'Billing']);
});

test('a group can be deleted', function () {
    $group = Group::create(['name' => 'Support']);

    $this->delete(route('groups.destroy', $group))
        ->assertRedirect(route('groups.index'));

    $this->assertDatabaseMissing('groups', ['id' => $group->id]);
});
