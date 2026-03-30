<?php


namespace App;


use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    protected $table='quotation';
    protected $primaryKey='idquotation';

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_idcustomer', 'idcustomer');
    }

    public function crane()
    {
        return $this->belongsTo(Cranes::class, 'cranes_idcranes', 'idcranes');
    }
}
