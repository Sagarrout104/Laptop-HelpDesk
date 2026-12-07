<?php
namespace App\Policies;
use App\Models\Laptop;
use App\Models\User;
use App\Models\LaptopAssignment;
class LaptopPolicy {
 public function view(User $user,Laptop $laptop): bool {
  if($user->hasAnyRole(['Admin','HelpDesk'])) return true;
  return LaptopAssignment::where('laptop_id',$laptop->id)->where('user_id',$user->id)->whereNull('returned_at')->exists();
 }
}
