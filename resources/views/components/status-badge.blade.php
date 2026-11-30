@props(['status' => null])

@php
    $statusValue = is_object($status) && isset($status->name) ? $status->name : $status;
    $normalized = \Illuminate\Support\Str::of((string) $statusValue)->lower()->replace([' ', '-'], '_')->toString();

    $color = match ($normalized) {
        'open' => 'blue',
        'in_progress' => 'amber',
        'paused' => 'gray',
        'resolved' => 'emerald',
        default => 'zinc',
    };

    $label = $statusValue ? \Illuminate\Support\Str::of((string) $statusValue)->replace('_', ' ')->title()->toString() : '—';
@endphp

@if (filled($statusValue))
    <flux:badge :color="$color">{{ $label }}</flux:badge>
@else
    <span class="text-zinc-500 dark:text-zinc-400">—</span>
@endif
