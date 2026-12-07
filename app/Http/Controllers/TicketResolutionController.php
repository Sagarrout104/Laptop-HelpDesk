<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketResolution;
use App\Models\TicketStatusHistory;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketResolutionController extends Controller
{
    public function store(Request $request, Ticket $ticket, AuditService $audit)
    {
        $this->authorize('resolve', $ticket);

        $data = $request->validate([
            'resolution_details' => ['required', 'string', 'min:5', 'max:10000'],
            'resolution_remarks' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($ticket, $data) {
            $ticket = Ticket::query()->lockForUpdate()->findOrFail($ticket->id);
            abort_if($ticket->status === 'resolved' || $ticket->resolution()->exists(), 422, 'Ticket is already resolved.');

            TicketResolution::create([
                'ticket_id' => $ticket->id,
                'resolution_details' => $data['resolution_details'],
                'resolution_remarks' => $data['resolution_remarks'] ?? null,
                'resolved_by' => auth()->id(),
                'resolved_at' => now(),
            ]);

            $oldStatus = $ticket->status;
            $ticket->update(['status' => 'resolved']);

            TicketStatusHistory::create([
                'ticket_id' => $ticket->id,
                'old_status' => $oldStatus,
                'new_status' => 'resolved',
                'changed_by' => auth()->id(),
                'remarks' => 'Ticket resolved',
                'changed_at' => now(),
            ]);
        });

        $audit->log('resolved', 'tickets', Ticket::class, $ticket->id, null, ['status' => 'resolved']);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket resolved successfully.');
    }
}
