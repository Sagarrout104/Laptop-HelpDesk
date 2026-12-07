<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller {
 public function index(){ $users=User::with('roles')->latest()->paginate(15);return view('users.index',compact('users')); }
 public function store(Request $r){
  $d=$r->validate(['name'=>'required|string|max:150','username'=>'required|string|max:100|unique:users','email'=>'nullable|email|unique:users','employee_id'=>'nullable|string|unique:users','password'=>'required|string|min:10','role'=>'required|in:Admin,HelpDesk,User']);
  $role=$d['role'];unset($d['role']);$d['password']=Hash::make($d['password']);$u=User::create($d);$u->assignRole($role);
  return back()->with('success','User created.');
 }
 public function update(Request $r,User $user){
  $d=$r->validate(['name'=>'required|string|max:150','is_active'=>'required|boolean']);$user->update($d);
  return back()->with('success','User updated.');
 }
 public function destroy(User $user){abort_if($user->id===auth()->id(),422,'You cannot deactivate your own account.');$user->delete();return back()->with('success','User deactivated.');}
}
