<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'HelpDesk', 'User']);
    }

    public function view(User $user, Ticket $ticket): bool
    {
        if ($user->hasAnyRole(['Admin', 'HelpDesk'])) {
            return true;
        }

        if (!$user->hasRole('User')) {
            return false;
        }

        // Employees can view tickets only for laptops currently assigned to them.
        return $user->activeAssignments()
            ->where('laptop_id', $ticket->laptop_id)
            ->exists();
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'HelpDesk', 'User']);
    }

    public function manage(User $user, Ticket $ticket): bool
    {
        return $user->hasAnyRole(['Admin', 'HelpDesk']);
    }

    public function resolve(User $user, Ticket $ticket): bool
    {
        return $this->manage($user, $ticket);
    }
}
