<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['ticket_number', 'laptop_id', 'raised_by', 'issue_type', 'issue_details', 'remarks', 'status'];
    public function laptop()
    {
        return $this->belongsTo(Laptop::class);
    }
    public function raiser()
    {
        return $this->belongsTo(User::class, 'raised_by');
    }
    public function resolution()
    {
        return $this->hasOne(TicketResolution::class);
    }
    public function statusHistories()
    {
        return $this->hasMany(TicketStatusHistory::class);
    }
}
