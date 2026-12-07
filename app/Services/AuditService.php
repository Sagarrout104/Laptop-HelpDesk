<?php
namespace App\Services;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
class AuditService {
 public function log(string $action,string $module,?string $type=null,?int $id=null,?array $old=null,?array $new=null): void {
  AuditLog::create(['user_id'=>Auth::id(),'action'=>$action,'module'=>$module,'entity_type'=>$type,'entity_id'=>$id,'old_values'=>$old,'new_values'=>$new,'ip_address'=>request()->ip(),'user_agent'=>request()->userAgent(),'created_at'=>now()]);
 }
}
