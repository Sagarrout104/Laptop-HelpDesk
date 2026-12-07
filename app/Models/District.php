<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class District extends Model {
    protected $fillable=['district_code','name','is_active'];
    public function blocks(){ return $this->hasMany(Block::class); }
}
