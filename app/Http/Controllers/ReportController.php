<?php
namespace App\Http\Controllers;
use App\Models\Laptop;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
class ReportController extends Controller {
 public function index(){
  $districtStats=DB::table('laptops')->join('blocks','laptops.block_id','=','blocks.id')->join('districts','blocks.district_id','=','districts.id')->select('districts.name',DB::raw('count(laptops.id) as total'))->groupBy('districts.name')->orderBy('districts.name')->get();
  $issueStats=Ticket::select('issue_type',DB::raw('count(*) as total'))->groupBy('issue_type')->get();
  return view('reports.index',compact('districtStats','issueStats'));
 }
}
