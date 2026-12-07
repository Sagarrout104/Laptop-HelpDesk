<?php
namespace App\Http\Controllers;
use App\Models\Laptop;
use App\Models\User;
use App\Models\LaptopAssignment;
use App\Services\AssignmentService;
use App\Services\AuditService;
use Illuminate\Http\Request;
class AssignmentController extends Controller {
 public function assign(Request $request,Laptop $laptop,AssignmentService $service,AuditService $audit){
  $data=$request->validate(['user_id'=>'required|exists:users,id','assignment_remarks'=>'nullable|string|max:2000']);
  $assignment=$service->assign($laptop,User::findOrFail($data['user_id']),auth()->id(),$data['assignment_remarks']??null);
  $audit->log('assigned','laptops',Laptop::class,$laptop->id,null,['user_id'=>$data['user_id']]);
  return back()->with('success','Laptop assigned successfully.');
 }
 public function return(Request $request,LaptopAssignment $assignment,AssignmentService $service){
  $request->validate(['return_remarks'=>'nullable|string|max:2000']);
  $service->return($assignment,auth()->id(),$request->return_remarks);
  return back()->with('success','Laptop returned successfully.');
 }
}
