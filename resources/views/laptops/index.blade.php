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

            {{-- @can('create laptops')
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createLaptop">
                    <i class="bi bi-plus-lg me-1"></i>
                    Add Laptop
                </button>
            @endcan --}}

            @can('export laptops')
                <a class="btn btn-outline-success" href="{{ route('exports.laptops', request()->query()) }}">
                    <i class="bi bi-file-earmark-excel me-1"></i>
                    Export
                </a>
            @endcan

        </div>
    </div>


    {{-- Existing Filters --}}
    <div class="card border-0 shadow-sm p-3 mb-3">

        <form method="GET" action="{{ route('laptops.index') }}" class="row g-3 align-items-end">

            {{-- District --}}
            <div class="col-md-3">
                <label for="district_id" class="form-label small fw-semibold">
                    District
                </label>

                <select name="district_id" id="district_id" class="form-select select2"
                    data-placeholder="Search district...">

                    <option value="">All Districts</option>

                    @foreach ($districts as $d)
                        <option value="{{ $d->id }}" @selected(request('district_id') == $d->id)>
                            {{ $d->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Block --}}
            <div class="col-md-3">
                <label for="block_id" class="form-label small fw-semibold">
                    Block
                </label>

                <select name="block_id" id="block_id" class="form-select select2" data-placeholder="Search block...">

                    <option value="">All Blocks</option>

                    @foreach ($blocks as $b)
                        <option value="{{ $b->id }}" @selected(request('block_id') == $b->id)>
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>
            </div>


            {{-- Laptop ID --}}
            <div class="col-md-3">

                <label class="form-label small fw-semibold">
                    Laptop ID
                </label>

                <input type="text" class="form-control" name="laptop_code" value="{{ request('laptop_code') }}"
                    placeholder="Search Laptop ID">

            </div>


            {{-- Filter Buttons --}}
            <div class="col-md-3 d-flex gap-2">

                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-funnel me-1"></i>
                    Filter
                </button>

                <a href="{{ route('laptops.index') }}" class="btn btn-light border">
                    Reset
                </a>

            </div>

        </form>

    </div>


    {{-- Laptop Inventory DataTable --}}
    <div class="card border-0 shadow-sm">

        <div class="table-responsive p-3">

            <table id="laptopsTable" class="table table-hover align-middle mb-0 w-100">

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

                    @foreach ($laptops as $i => $l)
                        <tr>

                            <td>{{ $i + 1 }}</td>

                            <td class="fw-semibold">
                                {{ $l->laptop_code }}
                            </td>

                            <td>
                                {{ $l->model ?? ($l->laptop_name ?? '—') }}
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

                                <a href="{{ route('laptops.show', $l) }}" class="btn btn-sm btn-light border">

                                    <i class="bi bi-eye me-1"></i>
                                    Details

                                </a>

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>


    {{-- Add Laptop Modal --}}
    @can('create laptops')

        <div class="modal fade" id="createLaptop" tabindex="-1" aria-labelledby="createLaptopLabel" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <form method="POST" action="{{ route('laptops.store') }}" class="modal-content">

                    @csrf

                    <div class="modal-header">

                        <h5 class="modal-title" id="createLaptopLabel">
                            Add Laptop
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        </button>

                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Laptop ID *</label>
                            <input type="text" name="laptop_code" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Laptop Name *</label>
                            <input type="text" name="laptop_name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Model</label>
                            <input type="text" name="model" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Serial Number</label>
                            <input type="text" name="serial_number" class="form-control">
                        </div>

                        <div class="mb-3">

                            <label class="form-label">Block *</label>

                            <select name="block_id" class="form-select" required>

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

                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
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


@push('styles')
    <style>
        #laptopsTable {
            width: 100% !important;
        }

        #laptopsTable thead th {
            white-space: nowrap;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #7c899b;
        }

        #laptopsTable tbody td {
            font-size: 13px;
            vertical-align: middle;
        }

        .dt-search input {
            border: 1px solid #dfe6ef;
            border-radius: 8px;
            padding: 8px 12px;
            margin-left: 8px;
        }

        .dt-length select {
            border: 1px solid #dfe6ef;
            border-radius: 8px;
            padding: 6px 10px;
        }

        .dt-paging .dt-paging-button {
            border-radius: 6px !important;
        }
    </style>
@endpush


@push('scripts')
    <script>
        $(document).ready(function() {

            // Prevent duplicate DataTables initialization
            if (!$.fn.DataTable.isDataTable('#laptopsTable')) {

                $('#laptopsTable').DataTable({
                    pageLength: 10,

                    lengthMenu: [10, 25, 50, 100],

                    searching: true,
                    ordering: true,
                    paging: true,
                    info: true,

                    order: [
                        [1, 'asc']
                    ],

                    columnDefs: [{
                        targets: [0, 8],
                        orderable: false,
                        searchable: false
                    }],

                    language: {
                        search: 'Search:',
                        searchPlaceholder: 'Search laptop, model, serial, district...',
                        lengthMenu: 'Show _MENU_ laptops',
                        info: 'Showing _START_ to _END_ of _TOTAL_ laptops',
                        infoEmpty: 'Showing 0 to 0 of 0 laptops',
                        zeroRecords: 'No matching laptops found',
                        emptyTable: 'No laptops available'
                    }
                });
            }

        });
    </script>
@endpush
