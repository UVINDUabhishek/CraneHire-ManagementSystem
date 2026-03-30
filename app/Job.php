<?php


namespace App;


use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table='job_card';
    protected $primaryKey='idjob_card';

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_idcustomer', 'idcustomer');
    }

    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_idquotation', 'idquotation');
    }
    
    public function product()
    {
        return $this->hasMany(Product::class, 'job_card_idjob_card', 'idjob_card');
    }

    public function crane()
    {
        return $this->belongsTo(CraneManagement::class, 'crane_management_idcrane_management');
    }


}