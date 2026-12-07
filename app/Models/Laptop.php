<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Laptop extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'laptop_code',
        'laptop_name',
        'model',
        'serial_number',
        'manufacturer',
        'processor',
        'ram',
        'storage',
        'purchase_date',
        'warranty_expiry_date',
        'block_id',
        'asset_status',
        'remarks',
        'created_by',
        'updated_by',
        'district_name',
        'delivery_location',
    ];
    protected function casts(): array
    {
        return ['purchase_date' => 'date', 'warranty_expiry_date' => 'date'];
    }
    public function block()
    {
        return $this->belongsTo(Block::class);
    }
    public function assignments()
    {
        return $this->hasMany(LaptopAssignment::class);
    }
    public function activeAssignment()
    {
        return $this->hasOne(LaptopAssignment::class)->whereNull('returned_at');
    }
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }


    public function laptopAssignments()
    {
        return $this->hasMany(LaptopAssignment::class);
    }
}
