<?php

namespace Database\Seeders;

use App\Enums\MessageCategory;
use App\Models\Group;
use App\Models\Message;
use App\Models\Organization;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\TicketEvents;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * @phpstan-type MessageSeedData array{author: string, category: MessageCategory, body: string, email_message_id: string}
 * @phpstan-type EventSeedData array{actor: string, field: string, old_value: string, new_value: string}
 * @phpstan-type TicketSeedData array{
 *     subject: string,
 *     requester: string,
 *     organization: string|null,
 *     group: string,
 *     assignee: string,
 *     status: string,
 *     messages: array<int, MessageSeedData>,
 *     events: array<int, EventSeedData>
 * }
 */
class TicketsAndRelatedDataSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedGroups();

        foreach ($this->tickets() as $ticket) {
            $this->seedTicket($ticket);
        }
    }

    /**
     * @return array<int, string>
     */
    private function groups(): array
    {
        return ['Support', 'Engineering', 'Billing', 'Onboarding'];
    }

    /**
     * @return array<int, TicketSeedData>
     */
    private function tickets(): array
    {
        return [
            [
                'subject' => 'Laptop will not connect to Wi-Fi',
                'requester' => 'customer.acme@example.com',
                'organization' => 'Acme Corp',
                'group' => 'Support',
                'assignee' => 'agent.acme@example.com',
                'status' => 'open',
                'messages' => [
                    [
                        'author' => 'customer.acme@example.com',
                        'category' => MessageCategory::Public,
                        'body' => 'My laptop stopped connecting to the office Wi-Fi after this morning update.',
                        'email_message_id' => 'seed-ticket-1-message-1@example.com',
                    ],
                    [
                        'author' => 'agent.acme@example.com',
                        'category' => MessageCategory::Internal,
                        'body' => 'RADIUS logs show the device is being rejected. Asking the user to rejoin the network.',
                        'email_message_id' => 'seed-ticket-1-message-2@example.com',
                    ],
                ],
                'events' => [
                    [
                        'actor' => 'agent.acme@example.com',
                        'field' => 'status',
                        'old_value' => 'open',
                        'new_value' => 'in_progress',
                    ],
                    [
                        'actor' => 'supervisor@example.com',
                        'field' => 'group',
                        'old_value' => 'None',
                        'new_value' => 'Support',
                    ],
                ],
            ],
            [
                'subject' => 'VPN disconnects every few minutes',
                'requester' => 'customer.globex@example.com',
                'organization' => 'Globex',
                'group' => 'Engineering',
                'assignee' => 'agent.globex@example.com',
                'status' => 'in_progress',
                'messages' => [
                    [
                        'author' => 'customer.globex@example.com',
                        'category' => MessageCategory::Public,
                        'body' => 'The VPN drops every few minutes while I am working from home.',
                        'email_message_id' => 'seed-ticket-2-message-1@example.com',
                    ],
                    [
                        'author' => 'agent.globex@example.com',
                        'category' => MessageCategory::Internal,
                        'body' => 'Client logs are attached for the network team to review.',
                        'email_message_id' => 'seed-ticket-2-message-2@example.com',
                    ],
                ],
                'events' => [
                    [
                        'actor' => 'agent.globex@example.com',
                        'field' => 'status',
                        'old_value' => 'open',
                        'new_value' => 'in_progress',
                    ],
                    [
                        'actor' => 'supervisor@example.com',
                        'field' => 'group',
                        'old_value' => 'Support',
                        'new_value' => 'Engineering',
                    ],
                ],
            ],
            [
                'subject' => 'Invoice shows the wrong billing address',
                'requester' => 'customer.acme@example.com',
                'organization' => 'Acme Corp',
                'group' => 'Billing',
                'assignee' => 'agent.acme@example.com',
                'status' => 'paused',
                'messages' => [
                    [
                        'author' => 'customer.acme@example.com',
                        'category' => MessageCategory::Public,
                        'body' => 'Our latest invoice lists the old billing address. Can you update it?',
                        'email_message_id' => 'seed-ticket-3-message-1@example.com',
                    ],
                    [
                        'author' => 'supervisor@example.com',
                        'category' => MessageCategory::Internal,
                        'body' => 'Billing confirmed the change. Waiting for the next invoice cycle to verify.',
                        'email_message_id' => 'seed-ticket-3-message-2@example.com',
                    ],
                ],
                'events' => [
                    [
                        'actor' => 'agent.acme@example.com',
                        'field' => 'status',
                        'old_value' => 'open',
                        'new_value' => 'paused',
                    ],
                    [
                        'actor' => 'supervisor@example.com',
                        'field' => 'assignee',
                        'old_value' => 'Unassigned',
                        'new_value' => 'Jordan Agent',
                    ],
                ],
            ],
            [
                'subject' => 'New employee needs email and chat access',
                'requester' => 'customer@example.com',
                'organization' => null,
                'group' => 'Onboarding',
                'assignee' => 'agent@example.com',
                'status' => 'open',
                'messages' => [
                    [
                        'author' => 'customer@example.com',
                        'category' => MessageCategory::Public,
                        'body' => 'Our new starter needs email and chat access before their first day.',
                        'email_message_id' => 'seed-ticket-4-message-1@example.com',
                    ],
                    [
                        'author' => 'agent@example.com',
                        'category' => MessageCategory::Internal,
                        'body' => 'Accounts are created. Manager approval is still outstanding.',
                        'email_message_id' => 'seed-ticket-4-message-2@example.com',
                    ],
                ],
                'events' => [
                    [
                        'actor' => 'agent@example.com',
                        'field' => 'status',
                        'old_value' => 'open',
                        'new_value' => 'in_progress',
                    ],
                    [
                        'actor' => 'admin@example.com',
                        'field' => 'group',
                        'old_value' => 'None',
                        'new_value' => 'Onboarding',
                    ],
                ],
            ],
            [
                'subject' => 'Shared drive permission request',
                'requester' => 'customer.acme@example.com',
                'organization' => 'Acme Corp',
                'group' => 'Support',
                'assignee' => 'agent.acme@example.com',
                'status' => 'resolved',
                'messages' => [
                    [
                        'author' => 'customer.acme@example.com',
                        'category' => MessageCategory::Public,
                        'body' => 'Could you grant the finance team access to the shared drive?',
                        'email_message_id' => 'seed-ticket-5-message-1@example.com',
                    ],
                    [
                        'author' => 'agent.acme@example.com',
                        'category' => MessageCategory::Public,
                        'body' => 'Permissions are applied and confirmed with the requester.',
                        'email_message_id' => 'seed-ticket-5-message-2@example.com',
                    ],
                ],
                'events' => [
                    [
                        'actor' => 'agent.acme@example.com',
                        'field' => 'status',
                        'old_value' => 'open',
                        'new_value' => 'in_progress',
                    ],
                    [
                        'actor' => 'agent.acme@example.com',
                        'field' => 'status',
                        'old_value' => 'in_progress',
                        'new_value' => 'resolved',
                    ],
                ],
            ],
            [
                'subject' => 'Ledger import fails at 80 percent',
                'requester' => 'customer.globex@example.com',
                'organization' => 'Globex',
                'group' => 'Engineering',
                'assignee' => 'agent.globex@example.com',
                'status' => 'in_progress',
                'messages' => [
                    [
                        'author' => 'customer.globex@example.com',
                        'category' => MessageCategory::Public,
                        'body' => 'The monthly ledger import stops at 80 percent with a timeout error.',
                        'email_message_id' => 'seed-ticket-6-message-1@example.com',
                    ],
                    [
                        'author' => 'agent.globex@example.com',
                        'category' => MessageCategory::Internal,
                        'body' => 'Engineering reproduced the timeout and is testing a larger batch size.',
                        'email_message_id' => 'seed-ticket-6-message-2@example.com',
                    ],
                ],
                'events' => [
                    [
                        'actor' => 'agent.globex@example.com',
                        'field' => 'status',
                        'old_value' => 'open',
                        'new_value' => 'in_progress',
                    ],
                    [
                        'actor' => 'supervisor@example.com',
                        'field' => 'group',
                        'old_value' => 'Support',
                        'new_value' => 'Engineering',
                    ],
                ],
            ],
            [
                'subject' => 'Voicemail is not forwarding to distribution list',
                'requester' => 'customer.globex@example.com',
                'organization' => 'Globex',
                'group' => 'Support',
                'assignee' => 'agent.globex@example.com',
                'status' => 'paused',
                'messages' => [
                    [
                        'author' => 'customer.globex@example.com',
                        'category' => MessageCategory::Public,
                        'body' => 'Voicemail messages are not forwarding to the shared distribution list.',
                        'email_message_id' => 'seed-ticket-7-message-1@example.com',
                    ],
                    [
                        'author' => 'agent.globex@example.com',
                        'category' => MessageCategory::Internal,
                        'body' => 'Carrier change is queued for the next maintenance window.',
                        'email_message_id' => 'seed-ticket-7-message-2@example.com',
                    ],
                ],
                'events' => [
                    [
                        'actor' => 'agent.globex@example.com',
                        'field' => 'status',
                        'old_value' => 'open',
                        'new_value' => 'paused',
                    ],
                ],
            ],
            [
                'subject' => 'Onboarding checklist missing manager approval',
                'requester' => 'customer.acme@example.com',
                'organization' => 'Acme Corp',
                'group' => 'Onboarding',
                'assignee' => 'agent.acme@example.com',
                'status' => 'paused',
                'messages' => [
                    [
                        'author' => 'customer.acme@example.com',
                        'category' => MessageCategory::Public,
                        'body' => 'Manager approval is missing from the onboarding checklist for the new analyst.',
                        'email_message_id' => 'seed-ticket-8-message-1@example.com',
                    ],
                    [
                        'author' => 'agent.acme@example.com',
                        'category' => MessageCategory::Public,
                        'body' => 'Reminder sent to the manager. Waiting on approval before provisioning.',
                        'email_message_id' => 'seed-ticket-8-message-2@example.com',
                    ],
                ],
                'events' => [
                    [
                        'actor' => 'agent.acme@example.com',
                        'field' => 'status',
                        'old_value' => 'open',
                        'new_value' => 'paused',
                    ],
                    [
                        'actor' => 'supervisor@example.com',
                        'field' => 'group',
                        'old_value' => 'None',
                        'new_value' => 'Onboarding',
                    ],
                ],
            ],
        ];
    }

    private function seedGroups(): void
    {
        foreach ($this->groups() as $group) {
            Group::query()->firstOrCreate(['name' => $group]);
        }
    }

    /**
     * @param  TicketSeedData  $ticketData
     */
    private function seedTicket(array $ticketData): void
    {
        $ticket = Ticket::query()->firstOrCreate(
            ['subject' => $ticketData['subject']],
            [
                'requester_id' => $this->userId($ticketData['requester']),
                'organization_id' => $this->organizationId($ticketData['organization']),
                'group_id' => $this->groupId($ticketData['group']),
                'assignee_id' => $this->userId($ticketData['assignee']),
                'status' => $this->statusId($ticketData['status']),
            ],
        );

        foreach ($ticketData['messages'] as $message) {
            Message::query()->firstOrCreate(
                ['email_message_id' => $message['email_message_id']],
                [
                    'ticket_id' => $ticket->id,
                    'author_id' => $this->userId($message['author']),
                    'category' => $message['category'],
                    'body' => $message['body'],
                ],
            );
        }

        foreach ($ticketData['events'] as $event) {
            TicketEvents::query()->firstOrCreate([
                'ticket_id' => $ticket->id,
                'actor_id' => $this->userId($event['actor']),
                'field' => $event['field'],
                'old_value' => $event['old_value'],
                'new_value' => $event['new_value'],
            ]);
        }
    }

    private function userId(string $email): string
    {
        return User::query()->where('email', $email)->sole()->id;
    }

    private function organizationId(?string $name): ?string
    {
        if ($name === null) {
            return null;
        }

        return Organization::query()->where('name', $name)->sole()->id;
    }

    private function groupId(string $name): string
    {
        return Group::query()->where('name', $name)->sole()->id;
    }

    private function statusId(string $name): string
    {
        return Status::query()->where('name', $name)->sole()->id;
    }
}
