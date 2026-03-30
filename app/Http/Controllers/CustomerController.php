<?php

namespace App\Http\Controllers;

use App\Customer;
use App\Http\Controllers\Controller;
use http\Env\Response;
use Illuminate\Http\Request;

class CustomerController extends Controller
{

    public function customerFunction(){

        $customers = Customer::get();

        return view('Main_files.customer',['title'=>'Customer', 'customers'=>$customers]);
    }

   //Save Customer Start
   public function saveCustomer(Request $request){

    $company=$request['company'];
    $rNumber=$request['rNumber'];
    $vNumber=$request['vNumber'];
    $cAddress=$request['cAddress'];
    $bAddress=$request['bAddress'];
    $person=$request['person'];
    $contactNo=$request['contactNo'];
    $email=$request['email'];


//Validation Start

    $validator = \Validator::make($request->all(), [

        'company'      =>   'required|max:100',
        'rNumber'      =>   'required|max:20',
        'vNumber'      =>   'required|max:45',
        'cAddress'     =>   'required|max:200',
        'bAddress'     =>   'required|max:200',
        'person'       =>   'required|max:45',
        'contactNo'    =>   'required|max:10|min:10',
        'email'        =>   'required',


    ], [
        'company.required' =>  'Company name should be provided!',
        'company.max'  =>  'Company name must be less than 100 characters long.',

        'rNumber.required' =>  'Registration number should be provided!',
        'rNumber.max'  =>  'Registration number must be less than 20 characters long.',

        'vNumber.required' =>  'Vat number should be provided!',
        'vNumber.max'  =>  'Vat number must be less than 45 characters long.',

        'cAddress.required' =>  'Company address should be provided!',
        'cAddress.max'  =>  'Company address must be less than 200 characters long.',

        'bAddress.required' =>  'Billing address should be provided!',
        'bAddress.max'  =>  'Billing address must be less than 200 characters long.',

        'person.required' =>  'Contact person should be provided!',
        'person.max'  =>  'Contact person must be less than 45 characters long.',

        'contactNo.required' =>  'Contact Number should be provided!',
        'contactNo.max'  =>  'Contact Number must be 10 numbers.',
        'contactNo.min'  =>  'Contact Number must be 10 numbers.',

        'email.required'  =>  'Email should be provided!'


    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);  //key-value pairs 
    }


//Validation End


    $save=new Customer();

//$save->name=strtoupper($test);

    $save->company_name=$company;
    $save->registration_no=$rNumber;
    $save->vat_no=$vNumber;
    $save->company_address=$cAddress;
    $save->bill_address=$bAddress;
    $save->contact_person=$person;
    $save->contact_no=$contactNo;
    $save->email=$email;
    $save->status = 1;


    $save->save();

    return response()->json(['success'=>'Customer Created']);

    
}
//Save Customer End




//Update Customer Start
    public function updateCustomer(Request $request){

        $hiddenCustomerId = $request['hiddenCustomerId'];

        $company=$request['company'];
        $rNumber=$request['rNumber'];
        $vNumber=$request['vNumber'];
        $cAddress=$request['cAddress'];
        $bAddress=$request['bAddress'];
        $person=$request['person'];
        $contactNo=$request['contactNo'];
        $email=$request['email'];



        //Validation
        $validator = \Validator::make($request->all(), [


            'company'      =>   'required|max:100',
            'rNumber'      =>   'required|max:20',
            'vNumber'      =>   'required|max:45',
            'cAddress'     =>   'required|max:100',
            'bAddress'     =>   'required|max:100',
            'person'       =>   'required|max:45',
            'contactNo'    =>   'required|max:10|min:10',
            'email'        =>   'required',
    
    
        ], [
            'company.required' =>  'Company name should be provided!',
            'company.max'  =>  'Company name must be less than 100 characters long.',
    
            'rNumber.required' =>  'Registration number should be provided!',
            'rNumber.max'  =>  'Registration number must be less than 20 characters long.',
    
            'vNumber.required' =>  'Vat number should be provided!',
            'vNumber.max'  =>  'Vat number must be less than 45 characters long.',
    
            'cAddress.required' =>  'Company address should be provided!',
            'cAddress.max'  =>  'Company address must be less than 100 characters long.',
    
            'bAddress.required' =>  'Billing address should be provided!',
            'bAddress.max'  =>  'Billing address must be less than 100 characters long.',
    
            'person.required' =>  'Contact person should be provided!',
            'person.max'  =>  'Contact person must be less than 45 characters long.',
    
            'contactNo.required' =>  'Contact Number should be provided!',
            'contactNo.max'  =>  'Contact Number must be 10 numbers.',
            'contactNo.min'  =>  'Contact Number must be 10 numbers.',
    
            'email.required'  =>  'Email should be provided!'
    
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }



        $update = Customer::find($hiddenCustomerId);

        $update->company_name=$company;
        $update->registration_no=$rNumber;
        $update->vat_no=$vNumber;
        $update->company_address=$cAddress;
        $update->bill_address=$bAddress;
        $update->contact_person=$person;
        $update->contact_no=$contactNo;
        $update->email=$email;
        $update->status = 1;

        $update->save();

        return response()->json(['success'=>'Customer Updated']);
    }
//Update Customer End





}

