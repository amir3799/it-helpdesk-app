<x-layouts::auth :title="__('Verify email')">
    <div class="flex flex-col gap-6">
        <x-auth-header
            :title="__('Verify your email address')"
            :description="__('We have sent a verification link to your email address. Please check your inbox and click the link to continue.')"
        />

        @if (session('status') === 'verification-link-sent')
            <div class="rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700 dark:border-green-900 dark:bg-green-950 dark:text-green-300">
                {{ __('A new verification link has been sent to your email address.') }}
            </div>
        @endif

        <div class="flex flex-col gap-3">
            <p class="text-center text-sm text-zinc-600 dark:text-zinc-400">
                {{ __('If you did not receive the email, you can request another one.') }}
            </p>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <flux:button variant="primary" type="submit" class="w-full" data-test="resend-verification-button">
                    {{ __('Resend verification email') }}
                </flux:button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <flux:button variant="ghost" type="submit" class="w-full">
                    {{ __('Log out') }}
                </flux:button>
            </form>
        </div>
    </div>
</x-layouts::auth>
