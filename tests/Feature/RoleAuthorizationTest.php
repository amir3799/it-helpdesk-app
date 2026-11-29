<?php

use App\Enums\UserRole;
use App\Models\User;

/**
 * @return array<string, string>
 */
function roleAuthorizationRoutes(): array
{
    return [
        'dashboard' => route('dashboard'),
        'tickets' => route('tickets.index'),
        'messages' => route('messages.index'),
        'ticket events' => route('ticket-events.index'),
        'organizations' => route('organizations.index'),
        'groups' => route('groups.index'),
        'statuses' => route('statuses.index'),
        'users' => route('users.index'),
    ];
}

test('admins can access every route', function () {
    $this->actingAs(User::factory()->admin()->create());

    foreach (roleAuthorizationRoutes() as $url) {
        $this->get($url)->assertOk();
    }
});

test('supervisors and agents can access every route except users', function (UserRole $role) {
    $this->actingAs(User::factory()->create(['role' => $role]));

    foreach (roleAuthorizationRoutes() as $name => $url) {
        if ($name === 'users') {
            $this->get($url)->assertForbidden();

            continue;
        }

        $this->get($url)->assertOk();
    }
})->with([UserRole::Supervisor, UserRole::Agent]);

test('customers can only access the dashboard tickets ticket events and messages', function () {
    $this->actingAs(User::factory()->customer()->create());

    $allowedRoutes = ['dashboard', 'tickets', 'messages', 'ticket events'];

    foreach (roleAuthorizationRoutes() as $name => $url) {
        if (in_array($name, $allowedRoutes, true)) {
            $this->get($url)->assertOk();

            continue;
        }

        $this->get($url)->assertForbidden();
    }
});
