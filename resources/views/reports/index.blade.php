@extends('layouts.app')
@section('title','Reports')
@section('content')
<h3 class="page-title mb-4">Reports & analytics</h3><div class="row g-3"><div class="col-lg-7"><div class="card p-4"><h5>District-wise laptop count</h5><table class="table"><thead><tr><th>District</th><th>Total laptops</th></tr></thead><tbody>@foreach($districtStats as $r)<tr><td>{{ $r->name }}</td><td>{{ $r->total }}</td></tr>@endforeach</tbody></table></div></div><div class="col-lg-5"><div class="card p-4"><h5>Issue type summary</h5>@foreach($issueStats as $r)<div class="d-flex justify-content-between border-bottom py-3"><span>{{ ucfirst($r->issue_type) }}</span><strong>{{ $r->total }}</strong></div>@endforeach</div></div></div>
@endsection
