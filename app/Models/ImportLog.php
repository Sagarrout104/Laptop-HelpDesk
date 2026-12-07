<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ImportLog extends Model {
    protected $fillable=['imported_by','file_name','file_path','total_rows','success_count','failed_count','import_status'];
    public function errors(){ return $this->hasMany(ImportErrorLog::class); }
}
