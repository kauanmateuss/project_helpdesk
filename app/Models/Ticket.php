<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;

    public const array STATUSES = ['aberto', 'em_andamento', 'aguardando', 'resolvido'];

    protected $fillable = [
        'user_id', 'assigned_to', 'title', 'description', 'category', 'priority', 'status',
        'department', 'environment', 'platform', 'due_at', 'resolved_at',
    ];

    protected function casts(): array
    {
        return ['due_at' => 'datetime', 'resolved_at' => 'datetime', 'attachments' => 'array'];
    }

    #[Scope]
    protected function visibleTo(Builder $query, User $user): void
    {
        if ($user->isAdmin()) {
            return;
        }

        $query->where(function (Builder $ownedOrAssigned) use ($user): void {
            $ownedOrAssigned->whereBelongsTo($user, 'user');
            if ($user->isAgente()) {
                $ownedOrAssigned->orWhere('assigned_to', $user->id);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->oldest()->orderBy('id');
    }
}
