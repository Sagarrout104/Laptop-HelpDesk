<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaptopAssignment extends Model
{
    protected $fillable = [
        'laptop_id',
        'user_id',
        'assigned_at',
        'returned_at',
        'assigned_by',
        'returned_by',
        'assignment_remarks',
        'return_remarks',
        'excel_sl_no',
        'delivery_challan_no',
        'consign_address',
        'delivery_location',
        'installation_date',
        'acceptance_date',
        'seal'
    ];
    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'returned_at' => 'datetime',
            'installation_date' => 'date',
            'acceptance_date' => 'date',
        ];
    }
    public function laptop()
    {
        return $this->belongsTo(Laptop::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
