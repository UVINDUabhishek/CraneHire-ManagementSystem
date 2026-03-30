<?php


namespace App;


use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table='product';
    protected $primaryKey='idproduct';
    
    public function managecrane()
    {
        return $this->belongsTo(Cranemanage::class, 'crane_management_idcrane_management', 'idcrane_management');
    }

    public function product()
    {
        return $this->hasMany(Product::class, 'job_card_idjob_card', 'idjob_card');
    }

    
    
} 