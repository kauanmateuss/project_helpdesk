<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class TicketCommentController extends Controller
{
    public function store(Request $request, string $ticket): Response
    {
        $record = Ticket::visibleTo($request->user())->findOrFail($ticket);
        $data = $request->validate(['body' => ['required', 'string', 'max:10000']], [
            'body.required' => 'Escreva uma resposta.',
            'body.max' => 'Use no máximo 10.000 caracteres.',
        ]);

        DB::transaction(function () use ($record, $request, $data): void {
            $record->comments()->create([...$data, 'user_id' => $request->user()->id]);
            $record->touch();
        });

        return response()->noContent();
    }
}
