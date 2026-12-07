@extends('layouts.app')
@section('title', 'OCAC Laptop Excel Import')
@section('content')
<div class="container-fluid">
    <h3 class="page-title">OCAC Laptop Import</h3>
    <p class="text-secondary">Upload the OCAC workbook. Each serial number creates one laptop and an assignment to the signing authority.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        <div class="alert alert-info mb-3">
            Imported rows: {{ session('imported', 0) }} | Failed rows: {{ session('failed', 0) }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if (session('rowErrors'))
        <div class="card p-3 mb-3">
            <h5>Rows requiring correction</h5>
            <div class="table-responsive"><table class="table table-sm">
                <thead><tr><th>Excel row</th><th>Serial number(s)</th><th>Error</th></tr></thead>
                <tbody>
                @foreach (session('rowErrors') as $error)
                    <tr><td>{{ $error['row'] }}</td><td>{{ $error['serial_number'] ?? '-' }}</td><td>{{ $error['message'] }}</td></tr>
                @endforeach
                </tbody>
            </table></div>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-7"><div class="card p-4">
            <form method="POST" action="{{ route('imports.laptops.store') }}" enctype="multipart/form-data">
                @csrf
                <label class="form-label" for="file">Choose OCAC Excel/CSV file</label>
                <input id="file" type="file" name="file" class="form-control mb-3" accept=".xlsx,.xls,.csv" required>
                @error('file')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                <div class="small text-secondary mb-3">Maximum file size: 10 MB. The first worksheet must contain the OCAC column headings.</div>
                <button type="submit" class="btn btn-primary">Validate and import</button>
            </form>
        </div></div>
        <div class="col-lg-5"><div class="card p-4">
            <h5>Expected OCAC headings</h5>
            <p class="small text-secondary mb-2">The importer reads the source headings including the original spelling:</p>
            <ul class="small mb-0">
                <li>Sl.No</li><li>Dist.Name</li><li>Laptop Delivery Location</li>
                <li>Delivery Challan No</li><li>Consign Address</li><li>Laptop Make/Model</li>
                <li>Product Serail No</li><li>Qty</li><li>Delivery cum Installation Date</li>
                <li>Name of the Signing Authority</li><li>Designation</li><li>Seal</li>
                <li>Customer Acceptance Date</li>
            </ul>
        </div></div>
    </div>
</div>
@endsection
