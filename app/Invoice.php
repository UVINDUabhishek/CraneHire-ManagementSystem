<?php


namespace App;


use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table='invoice';
    protected $primaryKey='idinvoice';


    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_idcustomer', 'idcustomer');
    }

    public function job()
    {
        return $this->belongsTo(Job::class, 'job_card_idjob_card', 'idjob_card');
    }

    public function managecrane()
    {
        return $this->belongsTo(Cranemanage::class, 'crane_management_idcrane_management', 'idcrane_management');
    }
}