@extends('layouts.app')
@section('title', 'My Assigned Laptops')
@section('content')
<h3 class="page-title">My assigned laptops</h3>
<p class="text-secondary">All active laptops assigned to your account.</p>
<div class="row g-3">
    @forelse ($assignments as $assignment)
        <div class="col-12 col-xl-6">
            <div class="card p-4 h-100">
                <span class="badge text-bg-success align-self-start">Assigned to you</span>
                <h4 class="mt-3">{{ $assignment->laptop->laptop_name }}</h4>
                <div class="row g-3 mt-1">
                    @foreach ([
                        'Laptop ID' => $assignment->laptop->laptop_code,
                        'Model' => $assignment->laptop->model,
                        'Serial Number' => $assignment->laptop->serial_number,
                        'District' => optional(optional($assignment->laptop->block)->district)->name,
                        'Delivery Location' => $assignment->delivery_location ?? optional($assignment->laptop->block)->name,
                        'Assignment Date' => optional($assignment->assigned_at)->format('d M Y'),
                        'Installation Date' => optional($assignment->installation_date)->format('d M Y'),
                        'Acceptance Date' => optional($assignment->acceptance_date)->format('d M Y'),
                        'Asset Status' => $assignment->laptop->asset_status,
                    ] as $label => $value)
                        <div class="col-md-6">
                            <small class="text-secondary">{{ $label }}</small>
                            <div class="fw-semibold">{{ $value ?: '—' }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">No active laptops are assigned to your account.</div></div>
    @endforelse
</div>
<a href="{{ route('tickets.index') }}" class="btn btn-primary mt-4">View / Raise a ticket</a>
@endsection
