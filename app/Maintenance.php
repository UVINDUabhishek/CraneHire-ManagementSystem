<?php


namespace App;


use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $table='maintenance';
    protected $primaryKey='idmaintenance';
    
    public function managecrane()
    {
        return $this->belongsTo(Cranemanage::class, 'crane_management_idcrane_management', 'idcrane_management');
    }


}