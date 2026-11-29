<?php

use App\Models\Message;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\TicketEvents;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Dashboard')] class extends Component {
    /**
     * @return array<int, array{id: string, label: string, value: int}>
     */
    public function ticketStatusData(): array
    {
        return Status::query()
            ->leftJoinSub(
                $this->scopedTicketQuery(),
                'scoped_tickets',
                fn (JoinClause $join): JoinClause => $join->on('scoped_tickets.status', '=', 'statuses.id'),
            )
            ->selectRaw('statuses.id, statuses.name, count(scoped_tickets.id) as value')
            ->groupBy('statuses.id', 'statuses.name')
            ->orderBy('statuses.name')
            ->get()
            ->map(fn (object $status): array => [
                'id' => $status->id,
                'label' => Str::of($status->name)->replace('_', ' ')->title()->toString(),
                'value' => (int) $status->value,
            ])
            ->all();
    }

    /**
     * @return array<int, array{subject: string, field: string, oldValue: string, newValue: string}>
     */
    public function latestTicketEvents(): array
    {
        return $this->scopedTicketEventQuery()
            ->with('ticket:id,subject')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (TicketEvents $event): array => [
                'subject' => $event->ticket?->subject ?? __('Unknown ticket'),
                'field' => $event->field,
                'oldValue' => $event->old_value,
                'newValue' => $event->new_value,
            ])
            ->all();
    }

    /**
     * @return array<int, array{id: string, subject: string, status: string}>
     */
    public function openTickets(): array
    {
        return $this->scopedTicketQuery()
            ->with('statusRecord:id,name')
            ->whereHas('statusRecord', fn (Builder $query): Builder => $query->where('name', 'open'))
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (Ticket $ticket): array => [
                'id' => $ticket->id,
                'subject' => $ticket->subject,
                'status' => Str::of($ticket->statusRecord?->name ?? '')->replace('_', ' ')->title()->toString(),
            ])
            ->all();
    }

    /**
     * @return array<int, array{subject: string, author: string, body: string}>
     */
    public function latestMessages(): array
    {
        return $this->scopedMessageQuery()
            ->with(['author:id,name', 'ticket:id,subject'])
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (Message $message): array => [
                'subject' => $message->ticket?->subject ?? __('Unknown ticket'),
                'author' => $message->author?->name ?? __('Unknown author'),
                'body' => Str::limit($message->body, 80),
            ])
            ->all();
    }

    /**
     * @return Builder<Ticket>
     */
    private function scopedTicketQuery(): Builder
    {
        $query = Ticket::query();
        $user = $this->currentUser();

        if ($user?->isAgent()) {
            return $query->where('assignee_id', $user->getKey());
        }

        if ($user?->isCustomer()) {
            return $query->where('requester_id', $user->getKey());
        }

        return $query;
    }

    /**
     * @return Builder<TicketEvents>
     */
    private function scopedTicketEventQuery(): Builder
    {
        $query = TicketEvents::query();
        $user = $this->currentUser();

        if ($user?->isAgent()) {
            return $query->whereHas('ticket', fn (Builder $ticket): Builder => $ticket->where('assignee_id', $user->getKey()));
        }

        if ($user?->isCustomer()) {
            return $query->whereHas('ticket', fn (Builder $ticket): Builder => $ticket->where('requester_id', $user->getKey()));
        }

        return $query;
    }

    /**
     * @return Builder<Message>
     */
    private function scopedMessageQuery(): Builder
    {
        $query = Message::query();
        $user = $this->currentUser();

        if ($user?->isAgent()) {
            return $query->whereHas('ticket', fn (Builder $ticket): Builder => $ticket->where('assignee_id', $user->getKey()));
        }

        if ($user?->isCustomer()) {
            return $query->whereHas('ticket', fn (Builder $ticket): Builder => $ticket->where('requester_id', $user->getKey()));
        }

        return $query;
    }

    private function currentUser(): ?User
    {
        /** @var User|null $user */
        $user = Auth::user();

        return $user;
    }
}; ?>

<section class="w-full">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        <div>
            <flux:heading size="xl" level="1">{{ __('Dashboard') }}</flux:heading>
            <flux:subheading>{{ __('Overview of tickets and recent activity.') }}</flux:subheading>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
                <flux:heading size="lg" level="2">{{ __('Tickets by Status') }}</flux:heading>
                <flux:subheading class="mb-4">{{ __('Current ticket distribution by status.') }}</flux:subheading>

                <div class="mx-auto h-80 max-w-sm">
                    <canvas
                        data-ticket-status-chart
                        data-ticket-status-chart-data="{{ json_encode($this->ticketStatusData()) }}"
                    ></canvas>
                </div>
            </div>

            <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
                <div class="mb-4 flex items-start justify-between gap-4">
                    <div>
                        <flux:heading size="lg" level="2">{{ __('Latest Ticket Events') }}</flux:heading>
                        <flux:subheading>{{ __('Most recent ticket changes.') }}</flux:subheading>
                    </div>

                    <flux:button :href="route('ticket-events.index')" wire:navigate variant="ghost" size="sm">
                        {{ __('View all') }}
                    </flux:button>
                </div>

                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>{{ __('Subject') }}</flux:table.column>
                        <flux:table.column>{{ __('Field') }}</flux:table.column>
                        <flux:table.column>{{ __('Old Value') }}</flux:table.column>
                        <flux:table.column>{{ __('New Value') }}</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @foreach ($this->latestTicketEvents() as $event)
                            <flux:table.row :key="$event['subject'] . '-' . $loop->index">
                                <flux:table.cell variant="strong">{{ $event['subject'] }}</flux:table.cell>
                                <flux:table.cell>{{ $event['field'] }}</flux:table.cell>
                                <flux:table.cell>{{ $event['oldValue'] }}</flux:table.cell>
                                <flux:table.cell>{{ $event['newValue'] }}</flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
                <div class="mb-4 flex items-start justify-between gap-4">
                    <div>
                        <flux:heading size="lg" level="2">{{ __('Open Tickets') }}</flux:heading>
                        <flux:subheading>{{ __('Tickets currently waiting to be handled.') }}</flux:subheading>
                    </div>

                    <flux:button :href="route('tickets.index')" wire:navigate variant="ghost" size="sm">
                        {{ __('View all') }}
                    </flux:button>
                </div>

                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>{{ __('Subject') }}</flux:table.column>
                        <flux:table.column>{{ __('Status') }}</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @foreach ($this->openTickets() as $ticket)
                            <flux:table.row :key="$ticket['id']">
                                <flux:table.cell variant="strong">
                                    <flux:link :href="route('tickets.show', $ticket['id'])">{{ $ticket['subject'] }}</flux:link>
                                </flux:table.cell>
                                <flux:table.cell>{{ $ticket['status'] }}</flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            </div>

            <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
                <div class="mb-4 flex items-start justify-between gap-4">
                    <div>
                        <flux:heading size="lg" level="2">{{ __('Latest Messages') }}</flux:heading>
                        <flux:subheading>{{ __('Most recent ticket conversations.') }}</flux:subheading>
                    </div>

                    <flux:button :href="route('messages.index')" wire:navigate variant="ghost" size="sm">
                        {{ __('View all') }}
                    </flux:button>
                </div>

                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>{{ __('Subject') }}</flux:table.column>
                        <flux:table.column>{{ __('Author') }}</flux:table.column>
                        <flux:table.column>{{ __('Message') }}</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @foreach ($this->latestMessages() as $message)
                            <flux:table.row :key="$message['subject'] . '-' . $loop->index">
                                <flux:table.cell variant="strong">{{ $message['subject'] }}</flux:table.cell>
                                <flux:table.cell>{{ $message['author'] }}</flux:table.cell>
                                <flux:table.cell>{{ $message['body'] }}</flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            </div>
        </div>
    </div>
</section>
