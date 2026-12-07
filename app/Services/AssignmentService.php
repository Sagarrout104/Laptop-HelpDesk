<?php
namespace App\Services;
use App\Models\Laptop;
use App\Models\User;
use App\Models\LaptopAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class AssignmentService {
 public function assign(Laptop $laptop,User $user,int $actorId,?string $remarks=null): LaptopAssignment {
  return DB::transaction(function() use($laptop,$user,$actorId,$remarks) {
   if(LaptopAssignment::where('laptop_id',$laptop->id)->whereNull('returned_at')->lockForUpdate()->exists()) {
    throw ValidationException::withMessages(['laptop'=>'Laptop already has an active assignment.']);
   }
   if(LaptopAssignment::where('user_id',$user->id)->whereNull('returned_at')->lockForUpdate()->exists()) {
    throw ValidationException::withMessages(['user_id'=>'Employee already has an active laptop.']);
   }
   return LaptopAssignment::create(['laptop_id'=>$laptop->id,'user_id'=>$user->id,'assigned_at'=>now(),'assigned_by'=>$actorId,'assignment_remarks'=>$remarks]);
  });
 }
 public function return(LaptopAssignment $assignment,int $actorId,?string $remarks=null): void {
  DB::transaction(function() use($assignment,$actorId,$remarks) {
   $assignment->refresh();
   if($assignment->returned_at) throw ValidationException::withMessages(['assignment'=>'Assignment already returned.']);
   $assignment->update(['returned_at'=>now(),'returned_by'=>$actorId,'return_remarks'=>$remarks]);
  });
 }
}
