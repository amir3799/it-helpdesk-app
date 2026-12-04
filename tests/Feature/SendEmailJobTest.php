<?php

use App\Jobs\SendEmail;
use App\Mail\EmailMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

test('the send email job sends the message through the configured mailer', function () {
    Mail::fake();

    $job = new SendEmail(
        to: 'requester@example.com',
        subject: 'Your ticket has been updated',
        body: "Hello,\n\nAn agent has replied to your ticket.",
        toName: 'Ticket Requester',
    );

    expect($job)->toBeInstanceOf(ShouldQueue::class);

    $job->handle();

    Mail::assertSent(EmailMessage::class, function (EmailMessage $mail): bool {
        return $mail->hasTo('requester@example.com')
            && $mail->emailSubject === 'Your ticket has been updated'
            && $mail->emailBody === "Hello,\n\nAn agent has replied to your ticket.";
    });
});

test('the email message renders its subject and escapes the body', function () {
    $message = new EmailMessage(
        emailSubject: 'Ticket update',
        emailBody: "Hello,\n<script>alert('xss')</script>",
    );

    $rendered = $message->render();

    expect($rendered)
        ->toContain('Ticket update')
        ->toContain('Hello,<br />')
        ->toContain('&lt;script&gt;')
        ->not->toContain('<script>');
});
