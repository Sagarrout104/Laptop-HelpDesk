<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'employee_id', 'name', 'username', 'email', 'password', 'mobile',
        'is_active', 'designation', 'recipient_key', 'laptop_id',
    ];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array
    {
        return ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean'];
    }

    public function assignments() { return $this->hasMany(LaptopAssignment::class); }
    public function activeAssignments() { return $this->hasMany(LaptopAssignment::class)->whereNull('returned_at'); }
    public function activeAssignment() { return $this->hasOne(LaptopAssignment::class)->whereNull('returned_at'); }
    public function primaryLaptop() { return $this->belongsTo(Laptop::class, 'laptop_id'); }
    public function ticketsRaised() { return $this->hasMany(Ticket::class, 'raised_by'); }
}
