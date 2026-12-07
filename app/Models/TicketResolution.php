<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TicketResolution extends Model {
    protected $fillable=['ticket_id','resolution_details','resolution_remarks','resolved_by','resolved_at'];
    protected function casts(): array { return ['resolved_at'=>'datetime']; }
    public function ticket(){ return $this->belongsTo(Ticket::class); }
    public function resolver(){ return $this->belongsTo(User::class,'resolved_by'); }
}
