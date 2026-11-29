<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('new users are customers by default', function () {
    $user = User::factory()->create();

    expect($user->role)->toBe(UserRole::Customer)
        ->and($user->getRawOriginal('role'))->toBe('customer')
        ->and($user->isCustomer())->toBeTrue()
        ->and($user->isStaff())->toBeFalse()
        ->and($user->isAdmin())->toBeFalse();
});

test('roles are cast to the user role enum', function () {
    foreach (UserRole::cases() as $role) {
        $user = User::factory()->create(['role' => $role]);

        expect($user->role)->toBe($role)
            ->and($user->fresh()->role)->toBe($role);
    }
});

test('role helper methods reflect the assigned role', function () {
    $customer = User::factory()->customer()->create();
    $agent = User::factory()->agent()->create();
    $supervisor = User::factory()->supervisor()->create();
    $admin = User::factory()->admin()->create();

    expect($customer->isCustomer())->toBeTrue()
        ->and($customer->isStaff())->toBeFalse()
        ->and($agent->isAgent())->toBeTrue()
        ->and($agent->isStaff())->toBeTrue()
        ->and($supervisor->isSupervisor())->toBeTrue()
        ->and($supervisor->isStaff())->toBeTrue()
        ->and($admin->isAdmin())->toBeTrue()
        ->and($admin->isStaff())->toBeTrue();
});

test('role based authorization abilities are enforced', function () {
    $admin = User::factory()->admin()->create();
    $supervisor = User::factory()->supervisor()->create();
    $agent = User::factory()->agent()->create();
    $customer = User::factory()->customer()->create();

    expect(Gate::forUser($admin)->allows('admin'))->toBeTrue()
        ->and(Gate::forUser($admin)->allows('staff'))->toBeTrue()
        ->and(Gate::forUser($supervisor)->allows('staff'))->toBeTrue()
        ->and(Gate::forUser($supervisor)->denies('admin'))->toBeTrue()
        ->and(Gate::forUser($agent)->allows('staff'))->toBeTrue()
        ->and(Gate::forUser($agent)->denies('admin'))->toBeTrue()
        ->and(Gate::forUser($customer)->denies('staff'))->toBeTrue()
        ->and(Gate::forUser($customer)->denies('admin'))->toBeTrue();
});
