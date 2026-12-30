<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TicketAttachmentController extends Controller
{
    public function __invoke(Request $request, string $ticket, string $file): StreamedResponse
    {
        $record = Ticket::visibleTo($request->user())->findOrFail($ticket);
        $attachment = collect($record->attachments)->firstWhere('id', $file);
        abort_unless($attachment, 404);

        return Storage::disk('local')->download("ticket-attachments/{$record->id}/{$file}", $attachment['name'], [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
