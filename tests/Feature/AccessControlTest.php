<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use App\Models\Laptop;
use App\Models\District;
use App\Models\Block;
use App\Models\LaptopAssignment;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
class AccessControlTest extends TestCase {
 use RefreshDatabase;
 public function test_employee_cannot_view_another_employees_laptop(): void {
  $role=Role::create(['name'=>'User','guard_name'=>'web']);
  $employee=User::create(['name'=>'Employee A','username'=>'a','password'=>bcrypt('secret'),'is_active'=>true]);$employee->assignRole($role);
  $other=User::create(['name'=>'Employee B','username'=>'b','password'=>bcrypt('secret'),'is_active'=>true]);
  $district=District::create(['district_code'=>'D1','name'=>'District']);
  $block=Block::create(['district_id'=>$district->id,'block_code'=>'B1','name'=>'Block']);
  $laptop=Laptop::create(['laptop_code'=>'L1','laptop_name'=>'Laptop','block_id'=>$block->id,'created_by'=>$employee->id]);
  $this->actingAs($employee)->get(route('laptops.show',$laptop))->assertForbidden();
 }
}
