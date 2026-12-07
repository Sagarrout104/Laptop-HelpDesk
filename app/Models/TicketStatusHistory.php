<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TicketStatusHistory extends Model {
    public $timestamps=false;
    protected $fillable=['ticket_id','old_status','new_status','changed_by','remarks','changed_at'];
    protected function casts(): array { return ['changed_at'=>'datetime']; }
    public function ticket(){ return $this->belongsTo(Ticket::class); }
    public function changer(){ return $this->belongsTo(User::class,'changed_by'); }
}
