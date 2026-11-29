<?php

use App\Models\Status;
use App\Models\TicketEvents;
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
            ->leftJoin('tickets', 'tickets.status', '=', 'statuses.id')
            ->selectRaw('statuses.id, statuses.name, count(tickets.id) as value')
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
        return TicketEvents::query()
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
    </div>
</section>
