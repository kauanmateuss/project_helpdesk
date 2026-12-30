<?php

namespace App\Http\Controllers;

use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $tickets = Ticket::visibleTo($request->user());
        $counts = (clone $tickets)->groupBy('status')->selectRaw('status, count(*) as total')->pluck('total', 'status');
        $resolvedWithDeadline = (clone $tickets)->whereNotNull('resolved_at')->whereNotNull('due_at');

        return response()->json([
            'total' => $counts->sum(),
            'counts' => $counts,
            'within_sla' => (clone $resolvedWithDeadline)->whereColumn('resolved_at', '<=', 'due_at')->count(),
            'measured' => $resolvedWithDeadline->count(),
            'assigned' => (clone $tickets)->where('assigned_to', $request->user()->id)->count(),
            'resolved_today' => (clone $tickets)->whereDate('resolved_at', today())->count(),
            'overdue' => (clone $tickets)->where('status', '!=', 'resolvido')->where('due_at', '<', now())->count(),
            'urgent' => (clone $tickets)->where('priority', 'urgente')->where('status', '!=', 'resolvido')->count(),
            'recent' => TicketResource::collection($tickets->with('user:id,name')->latest('updated_at')->orderByDesc('id')->limit(5)->get()),
        ]);
    }
}
