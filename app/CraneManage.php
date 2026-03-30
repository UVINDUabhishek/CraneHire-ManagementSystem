<?php


namespace App;


use Illuminate\Database\Eloquent\Model;

class CraneManage extends Model
{
    protected $table='crane_management';
    protected $primaryKey='idcrane_management';

    public function crane()
        {
            return $this->belongsTo(Cranes::class, 'cranes_idcranes', 'idcranes');
        }

}
