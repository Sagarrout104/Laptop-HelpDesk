<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\District;
use App\Models\Block;
use App\Models\Laptop;
use App\Models\LaptopAssignment;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
  $permissions=['view dashboard','view laptops','create laptops','update laptops','assign laptops','raise tickets','view all tickets','resolve tickets','import laptops','export laptops','view reports','manage users'];
  foreach($permissions as $p) Permission::firstOrCreate(['name'=>$p,'guard_name'=>'web']);
  foreach(['Admin','HelpDesk','User'] as $r) Role::firstOrCreate(['name'=>$r,'guard_name'=>'web']);
  Role::findByName('Admin')->syncPermissions($permissions);
  Role::findByName('HelpDesk')->syncPermissions(['view dashboard','view laptops','raise tickets','view all tickets','resolve tickets','view reports']);
  Role::findByName('User')->syncPermissions(['view dashboard','raise tickets']);
  $admin=User::firstOrCreate(['username'=>'admin'],['name'=>'System Admin','email'=>'admin@example.com','password'=>Hash::make('Password@123'),'is_active'=>true]);
  $admin->syncRoles(['Admin']);
  $help=User::firstOrCreate(['username'=>'helpdesk'],['name'=>'HelpDesk Operator','email'=>'helpdesk@example.com','password'=>Hash::make('Password@123'),'is_active'=>true]);
  $help->syncRoles(['HelpDesk']);
  $employee=User::firstOrCreate(['username'=>'employee'],['employee_id'=>'EMP001','name'=>'Demo Employee','email'=>'employee@example.com','password'=>Hash::make('Password@123'),'is_active'=>true]);
  $employee->syncRoles(['User']);
  $district=District::firstOrCreate(['district_code'=>'KHD'],['name'=>'Khordha']);
  $block=Block::firstOrCreate(['block_code'=>'BBSR'],['district_id'=>$district->id,'name'=>'Bhubaneswar']);
  $laptop=Laptop::firstOrCreate(['laptop_code'=>'LAP-0001'],['laptop_name'=>'Dell Latitude','model'=>'Latitude 5420','serial_number'=>'DEMO-SN-001','block_id'=>$block->id,'created_by'=>$admin->id]);
  LaptopAssignment::firstOrCreate(['laptop_id'=>$laptop->id,'user_id'=>$employee->id,'returned_at'=>null],['assigned_at'=>now(),'assigned_by'=>$admin->id]);
 }
}
