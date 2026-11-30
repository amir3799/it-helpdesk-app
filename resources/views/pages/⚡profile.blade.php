<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Profile')] class extends Component {
    /**
     * Get the authenticated user with their organization.
     */
    public function account(): User
    {
        /** @var User $user */
        $user = Auth::user();

        return $user->loadMissing('organization');
    }
}; ?>

<section class="w-full">
    @php($account = $this->account())

    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <flux:heading size="xl" level="1">{{ __('My profile') }}</flux:heading>
                <flux:subheading>{{ __('Your account details and organization.') }}</flux:subheading>
            </div>

            <flux:button :href="route('profile.edit')" variant="primary" wire:navigate>
                {{ __('Edit profile') }}
            </flux:button>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
                <flux:heading size="lg" level="2">{{ __('Account information') }}</flux:heading>

                <dl class="mt-4 divide-y divide-zinc-200 dark:divide-zinc-700 dark:text-zinc-100">
                    <div class="px-0 py-3">
                        <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Name') }}</dt>
                        <dd class="mt-1 text-sm font-medium">{{ $account->name }}</dd>
                    </div>
                    <div class="px-0 py-3">
                        <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Email') }}</dt>
                        <dd class="mt-1 text-sm font-medium">{{ $account->email }}</dd>
                    </div>
                    <div class="px-0 py-3">
                        <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Role') }}</dt>
                        <dd class="mt-1 text-sm font-medium">{{ $account->role->name }}</dd>
                    </div>
                    <div class="px-0 py-3">
                        <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Member since') }}</dt>
                        <dd class="mt-1 text-sm font-medium">{{ $account->created_at?->format('M d, Y') ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="flex flex-col gap-6">
                <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
                    <flux:heading size="lg" level="2">{{ __('Organization') }}</flux:heading>

                    <dl class="mt-4 divide-y divide-zinc-200 dark:divide-zinc-700 dark:text-zinc-100">
                        <div class="px-0 py-3">
                            <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Name') }}</dt>
                            <dd class="mt-1 text-sm font-medium">{{ $account->organization?->name ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>
