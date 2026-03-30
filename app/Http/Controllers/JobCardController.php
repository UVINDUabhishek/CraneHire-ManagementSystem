<?php


namespace App\Http\Controllers;

use App\Job;
use App\Product;
use App\Cranes;
use App\Customer;
use App\Quotation;
use App\CraneManage;
use App\Invoice;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use http\Env\Response;
use Illuminate\Http\Request;

class JobCardController extends Controller
{


    public function jobCardFunction(){

        $customers = Customer::get();
        $quotations = Quotation::whereIn('status',[1])->get();
        $cranes = Cranes::get();
        $jobs = Job::get();
        $products = Product::with('managecrane.crane')->get();

        $managecranes = CraneManage::whereIn('status',[1])->get();

        return view('Main_files.jobCard',['title'=>'Job Card','customers'=>$customers, 'quotations'=>$quotations, 'cranes'=>$cranes, 'jobs'=>$jobs, 'products'=>$products, 'managecranes'=>$managecranes]);

    }

    

    //Save Job Start
   public function savejobCard(Request $request){

    $date=$request['date'];
    $customer=$request['customer'];
    $quotation=$request['quotation'];
    $description=$request['description'];



//Validation Start

    $validator = \Validator::make($request->all(), [

        'date'          =>   'required',
        'customer'      =>   'required',
        'quotation'     =>   'required',
        'description'   =>   'required|max:50',


    ], [
        'date.required' =>  'Date should be provided!',

        'customer.required' =>  'Customer should be provided!',

        'quotation.required' =>  'Quotation should be provided!',

        'description.required' =>  'Customer should be provided!',
        'description.max'  =>  'Description must be less than 50 characters long.'


    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);  //key-value pairs 
    }


//Validation End


    $job=new Job();

//$save->name=strtoupper($test);

    $job->job_date=$date;
    $job->customer_idcustomer=$customer;
    $job->quotation_idquotation=$quotation;
    $job->description=$description;

    $job->status=0;

    $job->save();



    $product=new Product();

    $product->location = null;
    $product->operator = null;
    $product->helper = null;
    $product->expected_start = null;
    $product->expected_end = null;
    $product->dispatch_date = null; 
    $product->return_date = null;
    $product->days_count = null;
    $product->total_hours = null;
    $product->description = null;

    $product->crane_management_idcrane_management = 1;
    $product->job_card_idjob_card = $job->idjob_card; 



    $product->save();

    return response()->json(['success'=>'Job Created']);

    
}
//Save Job End



//Update Job Start
    public function updateJob(Request $request){

        $hiddenJobId = $request['hiddenJobId'];

        $customer=$request['customer'];
        $quotation=$request['quotation'];
        $jobDescription=$request['jobDescription'];


        //Validation
        $validator = \Validator::make($request->all(), [

        'jobDescription'   =>   'required',

    ], [

        'jobDescription.required' =>  'Job description should be provided!'



        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        $update = Job::find($hiddenJobId);

        $update->customer_idcustomer=$customer;
        $update->quotation_idquotation=$quotation;
        $update->description=$jobDescription;

        $update->save();

        return response()->json(['success'=>'Job Updated']);
    }
//Update Job End




//Update Product Start
    public function updateProduct(Request $request){

        $hiddenProductId = $request['hiddenProductId'];

        $cranemanagemetid=$request['crane'];
        $location=$request['location'];
        $operator=$request['operator'];
        $helper=$request['helper'];
        $expectedStart=$request['expectedStart'];
        $expectedEnd=$request['expectedEnd'];
        $hours=$request['hours'];
        $productDescription=$request['productDescription'];

        
        $dispatchDateRaw = $request['dispatchdate'];
        $returnDateRaw = $request['returndate'];

        // Convert to Carbon dates
        $dispatchDate = Carbon::parse($dispatchDateRaw);
        $returnDate = Carbon::parse($returnDateRaw);

        // Calculate day difference
        $daysCount = $dispatchDate->diffInDays($returnDate, false);



        //Validation
        $validator = \Validator::make($request->all(), [

        'crane'           =>   'required',
        'location'        =>   'required|max:45',
        'operator'        =>   'required|max:45',
        'helper'          =>   'required|max:45',
        'expectedStart'   =>   'required',
        'expectedEnd'     =>   'required',


    ], [

        'crane.required' =>  'Crane type should be provided!',

        'location.required' =>  'Location should be provided!',
        'location.max'  =>  'Location must be less than 45 characters long.',

        'operator.required' =>  'Operator should be provided!',
        'operator.max'  =>  'Operator must be less than 45 characters long.',

        'helper.required' =>  'Helper should be provided!',
        'helper.max'  =>  'Helper must be less than 45 characters long.',

        'expectedStart.required' =>  'Expected start date should be provided!',

        'expectedEnd.required' =>  'Expected end date should be provided!'


        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }



        $update = Product::find($hiddenProductId);

        $update->crane_management_idcrane_management=$cranemanagemetid;
        $update->location=$location;
        $update->operator=$operator;
        $update->helper=$helper;
        $update->expected_start=$expectedStart;
        $update->expected_end=$expectedEnd;
        $update->dispatch_date=$dispatchDate ?? null;
        $update->return_date=$returnDate ?? null;
        $update->days_count=$daysCount;
        $update->total_hours=$hours;
        $update->description=$productDescription;

        $update->save();

        return response()->json(['success'=>'Product Updated']);


    }
//Update Product End





//Complete Job Start


    public function completeJob(Request $request) {

        $id=$request['id'];
        $qty=$request['qty'];
        $rate=$request['rate'];
        $mobilization=$request['mobilization'];
        $date=$request['date'];
        $crane=$request['crane'];
        $customer=$request['customer'];

        $cranecategory=$request['cranecategory'];
        $cranetype=$request['cranetype'];
        

        $description = $cranetype . ' ' . $cranecategory . ' Hire ';


        $job = Job::find($id);

        $job->status = 1;
        $job->save();


        // Create new invoice 
        
        $invoice=new Invoice();

        $invoice->description = $description;
        $invoice->qty = $qty;
        $invoice->unit_rate = $rate;
        $invoice->mobilization = $mobilization;
        $invoice->date = $date;
        $invoice->status = 0;
        $invoice->job_card_idjob_card = $id;
        $invoice->crane_management_idcrane_management = $crane;
        $invoice->customer_idcustomer = $customer;  

        $invoice->save();


        return response()->json(['success' => 'Job Completed']);

    }

        

//Complete Job End


}