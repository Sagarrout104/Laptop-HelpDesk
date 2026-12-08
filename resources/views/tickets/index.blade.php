@extends('layouts.app')

@section('title', auth()->user()->hasRole('User') ? 'My Tickets' : 'Ticket Management')

@section('content')

    <!-- Page Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="page-title mb-1">
                {{ auth()->user()->hasRole('User') ? 'My Tickets' : 'Ticket Management' }}
            </h3>

            <p class="text-secondary mb-0">
                {{ auth()->user()->hasRole('User')
                    ? 'View support tickets for your currently assigned laptop.'
                    : 'Review incoming issues, raise tickets and manage resolutions.' }}
            </p>
        </div>

        @unless (auth()->user()->hasRole('User'))
            <a href="#raise-ticket" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Raise Ticket
            </a>
        @endunless
    </div>

    <!-- Ticket Filter -->
    <div class="card p-3 mb-3">
        <form method="GET" action="{{ route('tickets.index') }}" class="row g-2 align-items-end">

            <div class="col-md-4">
                <label class="form-label small">Ticket Status</label>

                <select name="status" class="form-select">
                    <option value="">All statuses</option>

                    @foreach (['open', 'in_progress', 'resolved'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Filter
                </button>

                <a href="{{ route('tickets.index') }}" class="btn btn-light">
                    Reset
                </a>
            </div>

        </form>
    </div>

    <!-- Ticket Listing -->
    <div class="card">

        <div class="table-responsive">
            <table class="table mb-0">

                <thead>
                    <tr>
                        <th>Ticket No.</th>
                        <th>Laptop</th>
                        <th>Issue Type</th>
                        <th>Issue Details</th>

                        @unless (auth()->user()->hasRole('User'))
                            <th>Raised By</th>
                        @endunless

                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>

                            <td class="fw-semibold">
                                {{ $ticket->ticket_number }}
                            </td>

                            <td>
                                {{ $ticket->laptop?->laptop_code ?? 'N/A' }}
                            </td>

                            <td>
                                {{ ucfirst($ticket->issue_type) }}
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($ticket->issue_details, 45) }}
                            </td>

                            @unless (auth()->user()->hasRole('User'))
                                <td>
                                    {{ $ticket->raiser?->name ?? 'N/A' }}
                                </td>
                            @endunless

                            <td>
                                {{ $ticket->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <span
                                    class="badge text-bg-{{ $ticket->status === 'resolved' ? 'success' : ($ticket->status === 'in_progress' ? 'info' : 'warning') }}">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                            </td>

                            <td>
                                <a class="btn btn-sm btn-light" href="{{ route('tickets.show', $ticket) }}">
                                    View Details
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole('User') ? 7 : 8 }}"
                                class="text-center py-4 text-secondary">
                                No tickets found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="p-3">
            {{ $tickets->links() }}
        </div>

    </div>

    <!-- Raise Ticket Form: Admin and HelpDesk only -->
    @unless (auth()->user()->hasRole('User'))

        <div class="card p-4 mt-4" id="raise-ticket">

            <div class="mb-3">
                <h5 class="mb-1">Raise a HelpDesk Ticket</h5>

                <p class="text-secondary small mb-0">
                    Provide the device and issue details. HelpDesk will review and resolve the request.
                </p>
            </div>

            @if ($laptops->isEmpty())
                <div class="alert alert-warning mb-0">
                    No laptop is currently available.
                    Please add a laptop before raising a ticket.
                </div>
            @else
                <form method="POST" action="{{ route('tickets.store') }}" id="ticketForm">
                    @csrf

                    <div class="row g-3">

                        <!-- Laptop -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Laptop <span class="text-danger">*</span>
                            </label>

                            <select name="laptop_id" id="laptop_id" class="form-select" required>

                                <option value="">Select laptop</option>

                                @foreach ($laptops as $laptop)
                                    <option value="{{ $laptop->id }}" @selected(old('laptop_id') == $laptop->id)>

                                        {{ $laptop->laptop_code }}
                                        —
                                        {{ $laptop->model ?? $laptop->laptop_name }}

                                        ({{ $laptop->activeAssignment?->user?->name ?? 'Unassigned' }})
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Issue Type -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Issue Type <span class="text-danger">*</span>
                            </label>

                            <select name="issue_type" id="issue_type" class="form-select" required>

                                <option value="">Select issue type</option>

                                <option value="hardware" @selected(old('issue_type') === 'hardware')>
                                    Hardware Issue
                                </option>

                                <option value="software" @selected(old('issue_type') === 'software')>
                                    Software Issue
                                </option>

                            </select>
                        </div>


                        <!-- Expected Resolve Date -->
                        <div class="col-md-6">
                            <label for="resolve_date" class="form-label">
                                Expected Resolve Date
                            </label>

                            <input type="date" name="resolve_date" id="resolve_date" class="form-control"
                                value="{{ old('resolve_date') }}" min="{{ now()->toDateString() }}">

                            @error('resolve_date')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Issue Details -->
                        <div class="col-12">
                            <label class="form-label">
                                Issue Details <span class="text-danger">*</span>
                            </label>

                            <textarea name="issue_details" id="issue_details" class="form-control" rows="5"
                                placeholder="Describe the problem, when it started and any error message...">{{ old('issue_details') }}</textarea>

                        </div>


                        <!-- Submit -->
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send me-1"></i>
                                Submit Ticket
                            </button>
                        </div>

                    </div>
                </form>
            @endif

        </div>

    @endunless

@endsection
