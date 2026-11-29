<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersAndOrganizationsSeeder extends Seeder
{
    use WithoutModelEvents;

    private const PASSWORD = 'password';

    /**
     * Seed the application's organizations and users.
     */
    public function run(): void
    {
        $this->seedOrganizations();
        $this->seedUsers();
    }

    /**
     * @return array<int, array{name: string, share_tickets: bool}>
     */
    private function organizations(): array
    {
        return [
            ['name' => 'Acme Corp', 'share_tickets' => true],
            ['name' => 'Globex', 'share_tickets' => false],
            ['name' => 'Initech', 'share_tickets' => false],
        ];
    }

    /**
     * @return array<int, array{name: string, email: string, role: UserRole, organization: string|null}>
     */
    private function users(): array
    {
        return [
            ['name' => 'Avery Admin', 'email' => 'admin@example.com', 'role' => UserRole::Admin, 'organization' => null],
            ['name' => 'Riley Supervisor', 'email' => 'supervisor@example.com', 'role' => UserRole::Supervisor, 'organization' => 'Acme Corp'],
            ['name' => 'Jordan Agent', 'email' => 'agent.acme@example.com', 'role' => UserRole::Agent, 'organization' => 'Acme Corp'],
            ['name' => 'Taylor Agent', 'email' => 'agent.globex@example.com', 'role' => UserRole::Agent, 'organization' => 'Globex'],
            ['name' => 'Casey Agent', 'email' => 'agent@example.com', 'role' => UserRole::Agent, 'organization' => null],
            ['name' => 'Morgan Customer', 'email' => 'customer.acme@example.com', 'role' => UserRole::Customer, 'organization' => 'Acme Corp'],
            ['name' => 'Jamie Customer', 'email' => 'customer.globex@example.com', 'role' => UserRole::Customer, 'organization' => 'Globex'],
            ['name' => 'Alex Customer', 'email' => 'customer@example.com', 'role' => UserRole::Customer, 'organization' => null],
        ];
    }

    private function seedOrganizations(): void
    {
        foreach ($this->organizations() as $organization) {
            Organization::query()->firstOrCreate(
                ['name' => $organization['name']],
                ['share_tickets' => $organization['share_tickets']],
            );
        }
    }

    private function seedUsers(): void
    {
        $organizationIds = Organization::query()
            ->whereIn('name', array_column($this->organizations(), 'name'))
            ->pluck('id', 'name');

        $password = Hash::make(self::PASSWORD);

        foreach ($this->users() as $user) {
            User::query()->firstOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => $password,
                    'role' => $user['role']->value,
                    'organization_id' => $user['organization'] === null
                        ? null
                        : $organizationIds->get($user['organization']),
                    'email_verified_at' => now(),
                ],
            );
        }
    }
}
