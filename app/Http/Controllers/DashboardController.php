<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use App\Models\Ticket;
use App\Models\LaptopAssignment;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $laptops = Laptop::count();
        $assigned = LaptopAssignment::whereNull('returned_at')->count();
        $active = Ticket::whereIn('status', ['open', 'in_progress'])->count();
        $resolved = Ticket::where('status', 'resolved')->count();
        if ($user->hasRole('User')) {
            $assignments = $user->activeAssignments()->with('laptop.block.district')->latest('assigned_at')->get();
            $myTickets = Ticket::whereIn('laptop_id', $assignments->pluck('laptop_id'))->latest()->take(8)->get();
            $assignment = $assignments->first(); // Retained for existing dashboard view compatibility.
            return view('employee.dashboard', compact('assignment', 'assignments', 'myTickets'));
        }
        $recentTickets = Ticket::with(['laptop', 'raiser'])->latest()->take(8)->get();
        return view('dashboard', compact('laptops', 'assigned', 'active', 'resolved', 'recentTickets'));
    }
}
