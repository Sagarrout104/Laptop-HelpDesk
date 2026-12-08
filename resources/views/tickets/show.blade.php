@extends('layouts.app')

@section('title', 'Ticket Details')

@section('content')

    <!-- Page Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

        <div>
            <h3 class="page-title mb-1">
                {{ $ticket->ticket_number }}
            </h3>

            <p class="text-secondary mb-0">
                Raised {{ $ticket->created_at->format('d M Y, h:i A') }}
            </p>
        </div>

        <a href="{{ route('tickets.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left me-1"></i>
            Back to tickets
        </a>

    </div>

    <div class="row g-3">

        <!-- Left Column -->
        <div class="col-lg-7">

            <!-- Issue Information -->
            <div class="card p-4 mb-3">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <h5 class="mb-0">Issue Information</h5>

                    <span
                        class="badge text-bg-{{ $ticket->status === 'resolved' ? 'success' : ($ticket->status === 'in_progress' ? 'info' : 'warning') }}">
                        {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                    </span>

                </div>

                <dl class="row mt-4 mb-0">

                    <dt class="col-sm-4 text-secondary">Ticket Number</dt>
                    <dd class="col-sm-8 fw-semibold">
                        {{ $ticket->ticket_number }}
                    </dd>

                    <dt class="col-sm-4 text-secondary">Laptop</dt>
                    <dd class="col-sm-8">
                        {{ $ticket->laptop?->laptop_code ?? 'N/A' }}
                        —
                        {{ $ticket->laptop?->model ?? ($ticket->laptop?->laptop_name ?? 'N/A') }}
                    </dd>

                    <dt class="col-sm-4 text-secondary">Assigned Employee</dt>
                    <dd class="col-sm-8">
                        {{ $ticket->laptop?->activeAssignment?->user?->name ?? 'Not currently assigned' }}
                    </dd>

                    <dt class="col-sm-4 text-secondary">Issue Type</dt>
                    <dd class="col-sm-8">
                        {{ ucfirst($ticket->issue_type) }}
                    </dd>

                    <dt class="col-sm-4 text-secondary">Raised By</dt>
                    <dd class="col-sm-8">
                        {{ $ticket->raiser?->name ?? 'N/A' }}
                    </dd>

                    <dt class="col-sm-4 text-secondary">Issue Details</dt>
                    <dd class="col-sm-8">
                        <div class="issue-text text-break">
                            {{ $ticket->issue_details }}
                        </div>
                    </dd>

                    <dt class="col-sm-4 text-secondary">Remarks</dt>
                    <dd class="col-sm-8">
                        <div class="issue-text text-break">
                            {{ $ticket->remarks ?: '—' }}
                        </div>
                    </dd>

                </dl>

            </div>


            <!-- Resolution Information -->
            <div class="card p-4 mb-3">

                <h5 class="mb-4">
                    <i class="bi bi-calendar-check me-2 text-primary"></i>
                    Resolution Information
                </h5>

                <div class="row g-4">

                    <!-- Expected Resolve Date -->
                    <div class="col-md-6">

                        <label class="text-secondary small fw-semibold">
                            Expected Resolve Date
                        </label>

                        <div class="fw-semibold mt-2">

                            @if ($ticket->resolve_date)
                                {{ $ticket->resolve_date->format('d M Y') }}
                            @else
                                <span class="text-muted">Not Set</span>
                            @endif

                        </div>

                    </div>

                    {{-- Actual Resolve Date --}}
                    <div class="col-md-6">

                        <label class="text-secondary small fw-semibold">
                            Actual Resolve Date
                        </label>

                        <div class="fw-semibold mt-2">

                            @php
                                $actualDate = $ticket->actual_resolve_date ?? $ticket->resolution?->resolved_at;
                            @endphp

                            @if ($actualDate)
                                {{ \Carbon\Carbon::parse($actualDate)->format('d M Y, h:i A') }}
                            @else
                                <span class="text-muted">Not Resolved</span>
                            @endif

                        </div>

                    </div>

                    <!-- Resolution Performance -->
                    @if ($ticket->resolve_date && $ticket->actual_resolve_date)

                        <div class="col-12">

                            <hr>

                            <label class="text-secondary small fw-semibold">
                                Resolution Performance
                            </label>

                            <div class="mt-2">

                                @if ($ticket->actual_resolve_date->toDateString() <= $ticket->resolve_date->toDateString())
                                    <span class="badge text-bg-success">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Resolved On Time
                                    </span>
                                @else
                                    <span class="badge text-bg-danger">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        Resolved Late
                                    </span>
                                @endif

                            </div>

                        </div>

                    @endif

                </div>

            </div>


            <!-- Resolution Details -->
            @if ($ticket->resolution)

                <div class="card p-4">

                    <h5 class="text-success mb-3">
                        <i class="bi bi-check-circle me-1"></i>
                        Resolution Details
                    </h5>

                    <div class="mb-3">

                        <label class="text-secondary small fw-semibold">
                            Resolution Description
                        </label>

                        <div class="issue-text text-break mt-1">
                            {{ $ticket->resolution->resolution_details }}
                        </div>

                    </div>

                    @if ($ticket->resolution->resolution_remarks)
                        <div class="mb-3">

                            <label class="text-secondary small fw-semibold">
                                Resolution Remarks
                            </label>

                            <div class="issue-text text-break mt-1">
                                {{ $ticket->resolution->resolution_remarks }}
                            </div>

                        </div>
                    @endif

                    <hr>

                    <small class="text-secondary">

                        <i class="bi bi-person-check me-1"></i>

                        Resolved by:
                        {{ $ticket->resolution->resolver?->name ?? 'N/A' }}

                        <br>

                        <i class="bi bi-calendar-check me-1"></i>

                        Resolved on:
                        {{ $ticket->resolution->resolved_at?->format('d M Y, h:i A') ?? 'N/A' }}

                    </small>

                </div>
            @elseif (auth()->user()->hasAnyRole(['Admin', 'HelpDesk']))
                <!-- Resolve Ticket Form -->
                <div class="card p-4">

                    <h5 class="mb-3">
                        <i class="bi bi-check-circle me-1"></i>
                        Resolve Ticket
                    </h5>

                    <form method="POST" action="{{ route('tickets.resolve', $ticket) }}">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Resolution Details
                                <span class="text-danger">*</span>
                            </label>

                            <textarea name="resolution_details" class="form-control" rows="4" required minlength="5" maxlength="10000"
                                placeholder="Describe how the issue was resolved...">{{ old('resolution_details') }}</textarea>

                            @error('resolution_details')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Resolution Remarks
                            </label>

                            <textarea name="resolution_remarks" class="form-control" rows="3" maxlength="5000"
                                placeholder="Additional remarks (optional)">{{ old('resolution_remarks') }}</textarea>

                            @error('resolution_remarks')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <button type="submit" class="btn btn-success">

                            <i class="bi bi-check-lg me-1"></i>
                            Mark as Resolved

                        </button>

                    </form>

                </div>

            @endif


            <!-- Start Working -->
            @if (
                !$ticket->resolution &&
                    auth()->user()->hasAnyRole(['Admin', 'HelpDesk']) &&
                    $ticket->status === 'open')
                <form method="POST" action="{{ route('tickets.start', $ticket) }}" class="mt-3">

                    @csrf

                    <button type="submit" class="btn btn-outline-primary">

                        <i class="bi bi-play-circle me-1"></i>
                        Start Working on Ticket

                    </button>

                </form>
            @endif

        </div>


        <!-- Right Column -->
        <div class="col-lg-5">

            <!-- Status Timeline -->
            <div class="card p-4">

                <h5 class="mb-4">
                    <i class="bi bi-clock-history me-1"></i>
                    Status Timeline
                </h5>

                @forelse ($ticket->statusHistories as $history)
                    <div class="border-start border-2 ps-3 pb-4 ms-2">

                        <strong>
                            {{ ucfirst(str_replace('_', ' ', $history->new_status)) }}
                        </strong>

                        <div class="small text-secondary mt-1">

                            {{ $history->changed_at->format('d M Y, h:i A') }}

                            <br>

                            <i class="bi bi-person me-1"></i>
                            {{ $history->changer?->name ?? 'System' }}

                        </div>

                        @if ($history->remarks)
                            <div class="small text-secondary mt-2">
                                {{ $history->remarks }}
                            </div>
                        @endif

                    </div>

                @empty

                    <p class="text-secondary mb-0">
                        No status history available.
                    </p>
                @endforelse

            </div>

        </div>

    </div>

@endsection


@push('styles')
    <style>
        .issue-text {
            white-space: pre-line;
            line-height: 1.7;
            color: #344054;
        }
    </style>
@endpush
