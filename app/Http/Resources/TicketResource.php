<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category,
            'priority' => $this->priority,
            'status' => $this->status,
            'department' => $this->department,
            'environment' => $this->environment,
            'platform' => $this->platform,
            'due_at' => $this->due_at,
            'resolved_at' => $this->resolved_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'requester' => $this->whenLoaded('user'),
            'assignee' => $this->whenLoaded('assignee'),
            'comments' => $this->whenLoaded('comments'),
            'attachments' => array_map(fn (array $file): array => [
                ...$file,
                'url' => route('tickets.attachments.download', ['ticket' => $this->id, 'file' => $file['id']], false),
            ], $this->attachments ?? []),
            'can_delete' => $request->user()->isAdmin() || $this->user_id === $request->user()->id,
        ];
    }
}
