<?php

use App\Models\Status;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->agent()->create());
});

test('statuses can be listed', function () {
    Status::create(['name' => 'open']);

    $this->get(route('statuses.index'))
        ->assertOk()
        ->assertSee('open');
});

test('a status can be created', function () {
    $this->post(route('statuses.store'), ['name' => 'open'])
        ->assertRedirect(route('statuses.index'));

    $this->assertDatabaseHas('statuses', ['name' => 'open']);
});

test('status names must be unique', function () {
    Status::create(['name' => 'open']);

    $this->post(route('statuses.store'), ['name' => 'open'])
        ->assertSessionHasErrors('name');
});

test('a status can be updated', function () {
    $status = Status::create(['name' => 'open']);

    $this->put(route('statuses.update', $status), ['name' => 'paused'])
        ->assertRedirect(route('statuses.index'));

    $this->assertDatabaseHas('statuses', ['id' => $status->id, 'name' => 'paused']);
});

test('a status can be deleted', function () {
    $status = Status::create(['name' => 'open']);

    $this->delete(route('statuses.destroy', $status))
        ->assertRedirect(route('statuses.index'));

    $this->assertDatabaseMissing('statuses', ['id' => $status->id]);
});
