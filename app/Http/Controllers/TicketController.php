<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    /**
     * Display ticket listing.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $this->authorize('viewAny', Ticket::class);

        $query = Ticket::with([
            'laptop.block.district',
            'raiser',
            'resolution.resolver',
        ]);

        // User can only view tickets for currently assigned laptops.
        if ($user->hasRole('User')) {

            $assignedLaptopIds = $user->activeAssignments()
                ->pluck('laptop_id');

            $query->whereIn('laptop_id', $assignedLaptopIds);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $tickets = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Laptop dropdown for Admin and HelpDesk
        $laptops = collect();

        if ($user->hasAnyRole(['Admin', 'HelpDesk'])) {

            $laptops = Laptop::with('activeAssignment.user')
                ->orderBy('laptop_code')
                ->get();
        }

        return view('tickets.index', compact('tickets', 'laptops'));
    }


    /**
     * Create a new ticket.
     */
    public function store(Request $request, TicketService $service)
    {
        $this->authorize('create', Ticket::class);

        /*
         * Convert Summernote HTML to plain text.
         * Paragraphs, line breaks and list items are preserved.
         */
        $plainText = function ($html) {

            if ($html === null || trim($html) === '') {
                return null;
            }

            // Remove script and style blocks completely.
            $html = preg_replace(
                '/<(script|style)\b[^>]*>.*?<\/\1>/is',
                '',
                $html
            );

            // Convert <br> to line breaks.
            $html = preg_replace(
                '/<br\s*\/?>/i',
                "\n",
                $html
            );

            // Convert list items to readable text.
            $html = preg_replace(
                '/<li\b[^>]*>/i',
                '- ',
                $html
            );

            $html = preg_replace(
                '/<\/li>/i',
                "\n",
                $html
            );

            // Add line breaks after block-level elements.
            $html = preg_replace(
                '/<\/(p|div|h[1-6]|blockquote)>/i',
                "\n",
                $html
            );

            // Remove remaining HTML tags.
            $text = strip_tags($html);

            // Decode HTML entities.
            $text = html_entity_decode(
                $text,
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
            );

            // Replace non-breaking spaces.
            $text = str_replace("\u{00A0}", ' ', $text);

            // Normalize spaces and line breaks.
            $text = preg_replace('/[ \t]+/', ' ', $text);
            $text = preg_replace('/ *\n */', "\n", $text);
            $text = preg_replace('/\n{3,}/', "\n\n", $text);

            return trim($text);
        };

        // Convert before validation so validation checks the actual stored text.
        $request->merge([
            'issue_details' => $plainText(
                $request->input('issue_details')
            ),
            'remarks' => $plainText(
                $request->input('remarks')
            ),
        ]);

        // Validate request.
        $data = $request->validate([

            'laptop_id' => [
                'required',
                'integer',
                Rule::exists('laptops', 'id')
                    ->whereNull('deleted_at'),
            ],

            'issue_type' => [
                'required',
                Rule::in(['hardware', 'software']),
            ],

            'issue_details' => [
                'required',
                'string',
                'min:10',
                'max:10000',
            ],

            'resolve_date' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],
            'remarks' => [
                'nullable',
                'string',
                'max:5000',
            ],

        ]);

        // Find laptop.
        $laptop = Laptop::findOrFail($data['laptop_id']);

        // Check whether the user can access this laptop.
        $this->authorize('view', $laptop);

        // Create ticket.
        $ticket = $service->create(
            $laptop,
            $data,
            $request->user()->id
        );

        return redirect()
            ->route('tickets.show', $ticket)
            ->with(
                'success',
                'Ticket ' . $ticket->ticket_number . ' created successfully.'
            );
    }


    /**
     * Display ticket details.
     */
    public function show(Ticket $ticket)
    {
        $this->authorize('view', $ticket);

        $ticket->load([
            'laptop.block.district',
            'laptop.activeAssignment.user',
            'raiser',
            'resolution.resolver',
            'statusHistories.changer',
        ]);

        return view('tickets.show', compact('ticket'));
    }


    /**
     * Move ticket to In Progress.
     */
    public function start(Ticket $ticket, TicketService $service)
    {
        $this->authorize('manage', $ticket);

        abort_if(
            $ticket->status === 'resolved',
            422,
            'Resolved tickets cannot be reopened.'
        );

        $service->changeStatus(
            $ticket,
            'in_progress',
            auth()->id(),
            'Work started by HelpDesk'
        );

        return back()->with('success', 'Ticket moved to In Progress.');
    }
}
