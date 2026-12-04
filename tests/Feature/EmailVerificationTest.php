<?php

use App\Jobs\SendEmailVerification;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\URL;

test('unverified users are redirected to the verification notice', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route('verification.notice'));
});

test('the verification job sends the verification notification', function () {
    Notification::fake();

    $user = User::factory()->unverified()->create();

    (new SendEmailVerification($user))->handle();

    Notification::assertSentTo($user, VerifyEmail::class);
});

test('the verification job does not notify an already verified user', function () {
    Notification::fake();

    $user = User::factory()->create();

    (new SendEmailVerification($user))->handle();

    Notification::assertNothingSent();
});

test('the verification notification links to the public verification route', function () {
    $user = User::factory()->unverified()->create();

    $mail = (new VerifyEmail)->toMail($user);

    expect($mail->actionUrl)->toContain('/email/confirm/'.$user->getKey().'/'.sha1($user->getEmailForVerification()));
});

test('users can verify their email from a signed public link', function () {
    $user = User::factory()->unverified()->create();

    $url = URL::temporarySignedRoute(
        'verification.verify.public',
        now()->addHour(),
        [
            'id' => $user->getKey(),
            'hash' => sha1($user->getEmailForVerification()),
        ],
    );

    $this->get($url)
        ->assertRedirect(route('login'))
        ->assertSessionHas('status');

    expect($user->refresh()->hasVerifiedEmail())->toBeTrue();
});

test('the verification notice redirects verified users to the dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('verification.notice'))
        ->assertRedirect(route('dashboard'));
});

test('users can request another verification email', function () {
    Queue::fake();

    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->post(route('verification.send'))
        ->assertSessionHas('status', 'verification-link-sent');

    Queue::assertPushed(SendEmailVerification::class, fn (SendEmailVerification $job): bool => $job->user->is($user));
});
