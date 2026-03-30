<?php


namespace App\Http\Controllers;

use App\Invoice;
use App\Customer;
use App\Http\Controllers\Controller;
use http\Env\Response;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{

    public function invoiceFunction(){

        $invoices = Invoice::get();

        return view('Main_files.invoice',['title'=>'Invoice', 'invoices'=>$invoices]);
    }




//Update Invoice Start
    public function updateInvoice(Request $request){

        $hiddenInvoiceId = $request['hiddenInvoiceId'];

        $qty=$request['qty'];
        $rate=$request['rate'];

        $description=$request['description'];
        $mobilization=$request['mobilization'];
        $status=$request['status'];
        $date=$request['date'];
        $jobid=$request['jobid'];
        $craneid=$request['craneid'];
        $customerid=$request['customerid'];




        //Validation
        $validator = \Validator::make($request->all(), [


            'qty'       =>   'required',
            'rate'      =>   'required',
    
    
        ], [
            'qty.required' =>  'Quantity should be provided!',
    
            'rate.required' =>  'Rate should be provided!'
    
    
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }



        $update = Invoice::find($hiddenInvoiceId);

        $update->qty=$qty;
        $update->unit_rate=$rate;

        $update->description=$description;
        $update->mobilization=$mobilization;
        $update->status=$status;
        $update->date=$date;
        $update->job_card_idjob_card=$jobid;
        $update->crane_management_idcrane_management=$craneid;
        $update->customer_idcustomer=$customerid;



        $update->save();

        return response()->json(['success'=>'Invoice Updated']);
    }
//Update Invoice End




}