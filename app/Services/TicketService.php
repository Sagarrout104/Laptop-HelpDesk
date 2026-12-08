<?php

namespace App\Services;

use App\Models\Laptop;
use App\Models\Ticket;
use App\Models\TicketStatusHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketService
{
    /**
     * Create a ticket and its initial status history.
     */
    public function create(
        Laptop $laptop,
        array $data,
        int $userId
    ): Ticket {
        return DB::transaction(function () use ($laptop, $data, $userId) {

            // Generate a unique ticket number.
            do {
                $ticketNumber = 'HD-' . now()->format('Y') . '-'
                    . str_pad(
                        (string) (Ticket::count() + 1),
                        6,
                        '0',
                        STR_PAD_LEFT
                    )
                    . '-' . Str::upper(Str::random(3));
            } while (Ticket::where('ticket_number', $ticketNumber)->exists());

            // Create ticket.
            $ticket = Ticket::create([
                'ticket_number' => $ticketNumber,
                'laptop_id' => $laptop->id,
                'raised_by' => $userId,
                'issue_type' => $data['issue_type'],
                'issue_details' => $data['issue_details'],
                'resolve_date' => $data['resolve_date'] ?? null,
                'actual_resolve_date' => null,
                'remarks' => $data['remarks'] ?? null,
                'status' => 'open',
            ]);

            // Record initial status history.
            TicketStatusHistory::create([
                'ticket_id' => $ticket->id,
                'old_status' => null,
                'new_status' => 'open',
                'changed_by' => $userId,
                'remarks' => 'Ticket created',
                'changed_at' => now(),
            ]);

            return $ticket;
        });
    }

    /**
     * Change ticket status and record history.
     */
    public function changeStatus(
        Ticket $ticket,
        string $status,
        int $userId,
        ?string $remarks = null
    ): void {

        DB::transaction(function () use (
            $ticket,
            $status,
            $userId,
            $remarks
        ) {

            $ticket = Ticket::whereKey($ticket->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $ticket->status;

            if ($oldStatus === 'resolved') {
                abort(422, 'Resolved tickets cannot be changed.');
            }

            $allowedStatuses = ['open', 'in_progress', 'resolved'];

            if (!in_array($status, $allowedStatuses, true)) {
                abort(422, 'Invalid ticket status.');
            }

            $resolvedAt = $status === 'resolved' ? now() : null;

            $ticket->update([
                'status' => $status,
                'actual_resolve_date' => $resolvedAt,
            ]);

            TicketStatusHistory::create([
                'ticket_id' => $ticket->id,
                'old_status' => $oldStatus,
                'new_status' => $status,
                'changed_by' => $userId,
                'remarks' => $remarks,
                'changed_at' => $resolvedAt ?? now(),
            ]);
        });
    }
}
