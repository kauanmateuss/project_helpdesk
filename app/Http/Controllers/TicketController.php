<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\UserRole;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class TicketController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(Ticket::STATUSES)],
            'priority' => ['nullable', Rule::enum(TicketPriority::class)],
            'department' => ['nullable', Rule::in(RegisterRequest::DEPARTMENTS)],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);

        $tickets = Ticket::visibleTo($request->user())->with('user:id,name');
        foreach (['status', 'priority', 'department'] as $field) {
            if (isset($filters[$field])) {
                $tickets->where($field, $filters[$field]);
            }
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $tickets->where(function (Builder $query) use ($search): void {
                $query->whereLike('title', '%'.$search.'%')
                    ->orWhereHas('user', fn (Builder $user) => $user->whereLike('name', '%'.$search.'%'));

                if (preg_match('/^#?([0-9]{1,18})$/D', $search, $match)) {
                    $query->orWhere('id', $match[1]);
                }
            });
        }

        return TicketResource::collection($tickets->latest('updated_at')->orderByDesc('id')->paginate(10)->withQueryString());
    }

    public function store(StoreTicketRequest $request): TicketResource
    {
        return $this->saveTicket($request);
    }

    public function show(Request $request, string $ticket): TicketResource
    {
        $resource = new TicketResource(Ticket::visibleTo($request->user())
            ->with(['user:id,name,email', 'assignee:id,name', 'comments.user:id,name'])->findOrFail($ticket));

        if ($request->user()->isAdmin()) {
            $resource->additional(['agents' => User::where('role', UserRole::Agente)->orderBy('name')->get(['id', 'name'])]);
        }

        return $resource;
    }

    public function update(StoreTicketRequest $request, string $ticket): TicketResource
    {
        return $this->saveTicket($request, $ticket);
    }

    private function saveTicket(StoreTicketRequest $request, ?string $id = null): TicketResource
    {
        $written = [];
        try {
            $record = DB::transaction(function () use ($request, $id, &$written): Ticket {
                $record = $id === null
                    ? $request->user()->tickets()->make(['status' => 'aberto', 'due_at' => now()->addHours($request->integer('sla_hours', 72))])
                    : Ticket::visibleTo($request->user())->lockForUpdate()->findOrFail($id);
                $record->fill($request->safe()->except(['sla_hours', 'attachments']));
                if ($record->isDirty('status')) {
                    $record->resolved_at = $record->status === 'resolvido' ? now() : null;
                }
                $record->save();

                $files = $request->file('attachments', []);
                $attachments = $record->attachments ?? [];
                if (count($files) + count($attachments) > 5) {
                    throw ValidationException::withMessages(['attachments' => 'O limite é de cinco anexos por chamado.']);
                }
                foreach ($files as $file) {
                    $path = $file->store("ticket-attachments/{$record->id}", 'local');
                    if ($path === false) {
                        throw new RuntimeException('Falha ao armazenar anexo.');
                    }
                    $written[] = $path;
                    $attachments[] = ['id' => basename($path), 'name' => $file->getClientOriginalName()];
                }
                if ($files !== []) {
                    $record->attachments = $attachments;
                    $record->save();
                }

                return $record;
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($written);
            throw $exception;
        }

        return new TicketResource($record->load('user:id,name'));
    }

    public function destroy(Request $request, string $ticket): Response
    {
        $record = Ticket::visibleTo($request->user())->findOrFail($ticket);
        abort_unless($request->user()->isAdmin() || $record->user_id === $request->user()->id, 403);
        $record->delete();
        Storage::disk('local')->deleteDirectory("ticket-attachments/{$record->id}");

        return response()->noContent();
    }
}
