<?php


namespace App\Http\Controllers;

use App\Quotation;
use App\Cranes;
use App\Customer;
use App\Http\Controllers\Controller;
use http\Env\Response;
use Illuminate\Http\Request;

class QuotationController extends Controller
{

    public function quotationFunction(){

        $customers = Customer::get();
        $cranes = Cranes::get();
        $quotations = Quotation::get();

        return view('Main_files.quotation',['title'=>'Quotation','customers'=>$customers, 'cranes'=>$cranes, 'quotations'=>$quotations]);
    }


    
   //Save Quotation Start
   public function saveQuotation(Request $request){

    $customer=$request['customer'];
    $validFrom=$request['validFrom'];
    $validTo=$request['validTo'];
    $crane_id=$request['crane_id'];

    $minHrs=$request['minHrs'];
    $minRate=$request['minRate'];
    $maxHrs=$request['maxHrs'];
    $maxRate=$request['maxRate'];
    $mobilization=$request['mobilization'];
    $description=$request['description'];


    //Validation Start

    $validator = \Validator::make($request->all(), [

        'customer'      =>   'required',
        'validFrom'     =>   'required',
        'validTo'       =>   'required',
        'crane_id'      =>   'required',

        'minHrs'        =>   'required|max:5',
        'minRate'       =>   'required|max:10',
        'maxHrs'        =>   'required|max:5',
        'maxRate'       =>   'required|max:10',
        'mobilization'  =>   'required|max:10',
        'description'   =>   'required|max:50',



    ], [

        'customer.required' =>  'Customer should be provided!',

        'validFrom.required' =>  'Valid from date should be provided!',

        'validTo.required' =>  'Valid to date should be provided!',

        'crane_id.required' =>  'Crane type should be provided!',

        'minHrs.required' =>  'Minimum hours should be provided!',
        'minHrs.max'  =>  'Minimum hours must be less than 5 characters long.',

        'minRate.required' =>  'Minimum rate should be provided!',
        'minRate.max'  =>  'Minimum rate must be less than 10 characters long.',

        'maxHrs.required' =>  'Maximum hours should be provided!',
        'maxHrs.max'  =>  'Maximum hours must be less than 5 characters long.',

        'maxRate.required' =>  'Maximum rate should be provided!',
        'maxRate.max'  =>  'Maximum rate must be less than 10 characters long.',

        'mobilization.required' =>  'Mobilization should be provided!',
        'mobilization.max'  =>  'Mobilization must be less than 10 characters long.',

        'description.required' =>  'Description should be provided!',
        'description.max'  =>  'Description must be less than 50 characters long.'


    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);  //key-value pairs 
    }


    //Validation End


    $save=new Quotation();

    //$save->name=strtoupper($test);

    $save->customer_idcustomer=$customer;
    $save->valid_from=$validFrom;
    $save->valid_to=$validTo;
    $save->cranes_idcranes=$crane_id;
    $save->min_hours=$minHrs;
    $save->min_rate=$minRate;
    $save->max_hours=$maxHrs;
    $save->max_rate=$maxRate;
    $save->mobilization=$mobilization;
    $save->description=$description;

    $save->status = 1;


    $save->save();

    return response()->json(['success'=>'Quotation Created']);

    
    }
    //Save Quotation End





//Update Quotation Start
    public function updateQuotation(Request $request){

        $hiddenQuotationId = $request['hiddenQuotationId'];

        $crane=$request['crane'];
        $vTo=$request['vTo'];

        $minHours=$request['minHours'];
        $minRate=$request['minRate'];
        $maxHours=$request['maxHours'];
        $maxRate=$request['maxRate'];
        $mobilization=$request['mobilization'];
        $description=$request['description'];



        //Validation
        $validator = \Validator::make($request->all(), [

        'crane'   =>   'required',
        'vTo'     =>   'required',

        'minHours'      =>   'required|max:5',
        'minRate'       =>   'required|max:10',
        'maxHours'      =>   'required|max:5',
        'maxRate'       =>   'required|max:10',
        'mobilization'  =>   'required|max:10',
        'description'   =>   'required|max:50',


    ], [

        'crane.required' =>  'Crane type should be provided!',

        'vTo.required' =>  'Valid to date should be provided!',

        'minHours.required' =>  'Minimum hours should be provided!',
        'minHours.max'  =>  'Minimum hours must be less than 5 characters long.',

        'minRate.required' =>  'Minimum rate should be provided!',
        'minRate.max'  =>  'Minimum rate must be less than 10 characters long.',

        'maxHours.required' =>  'Maximum hours should be provided!',
        'maxHours.max'  =>  'Maximum hours must be less than 5 characters long.',

        'maxRate.required' =>  'Maximum rate should be provided!',
        'maxRate.max'  =>  'Maximum rate must be less than 10 characters long.',

        'mobilization.required' =>  'Mobilization should be provided!',
        'mobilization.max'  =>  'Mobilization must be less than 10 characters long.',

        'description.required' =>  'Description should be provided!',
        'description.max'  =>  'Description must be less than 50 characters long.'
    

        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }



        $update = Quotation::find($hiddenQuotationId);

        $update->cranes_idcranes=$crane;
        $update->valid_to=$vTo;
        $update->min_hours=$minHours;
        $update->min_rate=$minRate;
        $update->max_hours=$maxHours;
        $update->max_rate=$maxRate;
        $update->mobilization=$mobilization;
        $update->description=$description;

        $update->save();

        return response()->json(['success'=>'Quotation Updated']);
    }
//Update Quotation End








}