@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h3 class="page-title mb-1">Overview</h3><p class="text-secondary mb-0">Monitor your organization's laptop assets and support activity.</p></div><span class="text-secondary small">{{ now()->format('d M Y') }}</span></div>
<div class="row g-3 mb-4">
@foreach([['Total laptops',$laptops,'bi-laptop','primary'],['Assigned laptops',$assigned,'bi-person-check','success'],['Active tickets',$active,'bi-ticket-perforated','warning'],['Resolved tickets',$resolved,'bi-check-circle','info']] as [$label,$value,$icon,$color])
<div class="col-12 col-sm-6 col-xl-3"><div class="card p-3 h-100"><div class="d-flex justify-content-between align-items-center"><div><div class="small text-secondary mb-2">{{ $label }}</div><div class="fs-3 fw-bold">{{ number_format($value) }}</div></div><div class="stat-icon text-{{ $color }}"><i class="bi {{ $icon }}"></i></div></div></div></div>
@endforeach
</div>
<div class="card"><div class="p-3 border-bottom d-flex justify-content-between"><div><h5 class="mb-0 fw-bold">Recent tickets</h5><small class="text-secondary">Latest support requests</small></div><a href="{{ route('tickets.index') }}" class="btn btn-sm btn-outline-primary">View all</a></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Ticket</th><th>Laptop</th><th>Issue</th><th>Raised by</th><th>Status</th><th></th></tr></thead><tbody>@forelse($recentTickets as $ticket)<tr><td class="fw-semibold">{{ $ticket->ticket_number }}</td><td>{{ $ticket->laptop->laptop_code }}</td><td>{{ ucfirst($ticket->issue_type) }}</td><td>{{ $ticket->raiser->name }}</td><td><span class="badge text-bg-{{ $ticket->status==='resolved'?'success':($ticket->status==='in_progress'?'info':'warning') }}">{{ str_replace('_',' ',ucfirst($ticket->status)) }}</span></td><td><a class="btn btn-sm btn-light" href="{{ route('tickets.show',$ticket) }}">Open</a></td></tr>@empty<tr><td colspan="6" class="text-center text-secondary py-4">No tickets found.</td></tr>@endforelse</tbody></table></div></div>
@endsection
