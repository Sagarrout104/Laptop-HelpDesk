<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ImportErrorLog extends Model {
    public $timestamps=false;
    protected $fillable=['import_log_id','row_number','laptop_code','error_message','row_data','created_at'];
    protected function casts(): array { return ['row_data'=>'array','created_at'=>'datetime']; }
}
