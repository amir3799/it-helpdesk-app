<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $subject
 * @property string $requester_id
 * @property string|null $organization_id
 * @property string|null $group_id
 * @property string $assignee_id
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $requester
 * @property-read User $assignee
 * @property-read Organization|null $organization
 * @property-read Group|null $group
 * @property-read Status|null $statusRecord
 * @property-read Collection<int, Message> $messages
 * @property-read Collection<int, Attachment> $attachments
 */
#[Fillable(['subject', 'requester_id', 'organization_id', 'group_id', 'assignee_id', 'status'])]
class Ticket extends Model
{
    use HasUuids;

    /**
     * Perform any actions required after the model boots.
     */
    protected static function booted(): void
    {
        static::deleting(function (Ticket $ticket): void {
            $ticket->attachments()->get()->each->delete();
        });
    }

    /**
     * Get the user who requested the ticket.
     *
     * @return BelongsTo<User, $this>
     */
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    /**
     * Get the organization the ticket belongs to.
     *
     * @return BelongsTo<Organization, $this>
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Get the group the ticket is assigned to.
     *
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Get the user assigned to the ticket.
     *
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * Get the status of the ticket.
     *
     * @return BelongsTo<Status, $this>
     */
    public function statusRecord(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status');
    }

    /**
     * Get the messages for the ticket.
     *
     * @return HasMany<Message, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'ticket_id');
    }

    /**
     * Get the attachments for the ticket.
     *
     * @return HasMany<Attachment, $this>
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'ticket_id');
    }
}
