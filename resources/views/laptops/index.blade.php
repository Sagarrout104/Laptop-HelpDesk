
@extends('layouts.app')

@section('title', 'Laptop Inventory')

@section('content')

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="page-title mb-1">Laptop Inventory</h3>
            <p class="text-secondary mb-0">
                Manage devices, assignments and support history.
            </p>
        </div>

        <div class="d-flex gap-2">
            @can('create laptops')
                <button class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#createLaptop">
                    <i class="bi bi-plus-lg me-1"></i>
                    Add Laptop
                </button>
            @endcan

            @can('export laptops')
                <a class="btn btn-outline-success"
                    href="{{ route('exports.laptops', request()->query()) }}">
                    <i class="bi bi-file-earmark-excel me-1"></i>
                    Export
                </a>
            @endcan
        </div>
    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm p-3 mb-3">
        <form method="GET" action="{{ route('laptops.index') }}"
            class="row g-3 align-items-end">

            <div class="col-md-3">
                <label class="form-label small fw-semibold">District</label>
                <select class="form-select" name="district_id">
                    <option value="">All Districts</option>

                    @foreach ($districts as $d)
                        <option value="{{ $d->id }}"
                            @selected(request('district_id') == $d->id)>
                            {{ $d->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold">Block</label>
                <select class="form-select" name="block_id">
                    <option value="">All Blocks</option>

                    @foreach ($blocks as $b)
                        <option value="{{ $b->id }}"
                            @selected(request('block_id') == $b->id)>
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold">Laptop ID</label>
                <input type="text"
                    class="form-control"
                    name="laptop_code"
                    value="{{ request('laptop_code') }}"
                    placeholder="Search Laptop ID">
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-search me-1"></i>
                    Filter
                </button>

                <a href="{{ route('laptops.index') }}"
                    class="btn btn-light border">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Laptop Inventory Table --}}
    <div class="card border-0 shadow-sm">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Sl.</th>
                        <th>Laptop ID</th>
                        <th>Model</th>
                        <th>Serial No.</th>
                        <th>District</th>
                        <th>Block</th>
                        <th>Assigned Employee</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($laptops as $i => $l)
                        <tr>
                            <td>
                                {{ $laptops->firstItem() + $i }}
                            </td>

                            <td class="fw-semibold">
                                {{ $l->laptop_code }}
                            </td>

                            <td>
                                {{ $l->model ?? $l->laptop_name ?? '—' }}
                            </td>

                            <td>
                                {{ $l->serial_number ?? '—' }}
                            </td>

                            <td>
                                {{ $l->block?->district?->name ?? '—' }}
                            </td>

                            <td>
                                {{ $l->block?->name ?? '—' }}
                            </td>

                            <td>
                                {{ $l->activeAssignment?->user?->name ?? 'Unassigned' }}
                            </td>

                            <td>
                                @if ($l->activeAssignment)
                                    <span class="badge text-bg-success">
                                        Assigned
                                    </span>
                                @else
                                    <span class="badge text-bg-secondary">
                                        Unassigned
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('laptops.show', $l) }}"
                                    class="btn btn-sm btn-light border">
                                    <i class="bi bi-eye me-1"></i>
                                    Details
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9"
                                class="text-center py-5 text-secondary">
                                <i class="bi bi-laptop fs-2 d-block mb-2"></i>
                                No laptops found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Correct Bootstrap Pagination --}}
        @if ($laptops->hasPages() || $laptops->total() > 0)
            <div class="card-footer bg-white border-0 p-3">
                <div class="d-flex flex-column flex-md-row
                    justify-content-between align-items-center gap-3">

                    <div class="text-secondary small">
                        Showing
                        <strong>{{ $laptops->firstItem() ?? 0 }}</strong>
                        to
                        <strong>{{ $laptops->lastItem() ?? 0 }}</strong>
                        of
                        <strong>{{ $laptops->total() }}</strong>
                        laptops
                    </div>

                    <div class="laptop-pagination">
                        {{ $laptops->onEachSide(1)->withQueryString()->links() }}
                    </div>

                </div>
            </div>
        @endif

    </div>

    {{-- Add Laptop Modal --}}
    @can('create laptops')
        <div class="modal fade" id="createLaptop" tabindex="-1"
            aria-labelledby="createLaptopLabel" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <form method="POST"
                    action="{{ route('laptops.store') }}"
                    class="modal-content">

                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title" id="createLaptopLabel">
                            Add Laptop
                        </h5>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Laptop ID *</label>
                            <input type="text"
                                name="laptop_code"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Laptop Name *</label>
                            <input type="text"
                                name="laptop_name"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Model</label>
                            <input type="text"
                                name="model"
                                class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Serial Number</label>
                            <input type="text"
                                name="serial_number"
                                class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Block *</label>
                            <select name="block_id"
                                class="form-select"
                                required>

                                <option value="">Select Block</option>

                                @foreach ($blocks as $b)
                                    <option value="{{ $b->id }}">
                                        {{ $b->district?->name ?? 'Unknown District' }}
                                        - {{ $b->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Asset Status</label>
                            <select name="asset_status" class="form-select">
                                <option value="Active">Active</option>
                                <option value="Under Repair">Under Repair</option>
                                <option value="Damaged">Damaged</option>
                                <option value="Retired">Retired</option>
                                <option value="Lost">Lost</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit" class="btn btn-primary">
                            Save Laptop
                        </button>
                    </div>

                </form>
            </div>
        </div>
    @endcan

@endsection
