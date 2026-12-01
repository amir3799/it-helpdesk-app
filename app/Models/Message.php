<?php

namespace App\Models;

use App\Enums\MessageCategory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $ticket_id
 * @property string $author_id
 * @property MessageCategory $category
 * @property string $body
 * @property string $email_message_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $author
 * @property-read Ticket $ticket
 */
#[Fillable(['ticket_id', 'author_id', 'category', 'body', 'email_message_id'])]
class Message extends Model
{
    use HasUuids;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => MessageCategory::class,
        ];
    }

    /**
     * Limit the query to messages the given user is allowed to see.
     *
     * @param  Builder<Message>  $query
     */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        $query->where(function (Builder $query) use ($user): void {
            $query->where('category', '!=', MessageCategory::Internal->value)
                ->orWhere('author_id', $user->id);
        });
    }

    /**
     * Determine whether the given user can see this message.
     */
    public function isVisibleTo(User $user): bool
    {
        return $this->category !== MessageCategory::Internal || $this->author_id === $user->id;
    }

    /**
     * Determine whether the message has been edited since it was created.
     */
    public function wasEdited(): bool
    {
        return $this->updated_at !== null
            && $this->created_at !== null
            && $this->updated_at->greaterThan($this->created_at);
    }

    /**
     * Get the user who authored the message.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Get the ticket the message belongs to.
     *
     * @return BelongsTo<Ticket, $this>
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }
}
