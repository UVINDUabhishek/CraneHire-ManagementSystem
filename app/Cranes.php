<?php


namespace App;


use Illuminate\Database\Eloquent\Model;

class Cranes extends Model
{
    protected $table='cranes';
    protected $primaryKey='idcranes';

    public function cranes()
    {
        return $this->belongsTo(Cranes::class, 'cranes_idcranes', 'idcranes');
    }

}