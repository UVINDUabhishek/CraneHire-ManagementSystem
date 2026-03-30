<?php


namespace App\Http\Controllers;

use App\Cranes;
use App\CraneManage;
use App\Http\Controllers\Controller;
use http\Env\Response;
use Illuminate\Http\Request;

class CraneManagementController extends Controller
{

    public function craneManagementFunction(){

        
        $allcranes = CraneManage::with('crane')->get();
        $cranes = Cranes::get();

        return view('Main_files.craneManagement',['title'=>'Crane Management', 'allcranes'=>$allcranes , 'cranes'=>$cranes ]);

    }




   //Save Crane Start
   public function saveCrane(Request $request){

    $crane_id=$request['crane_id'];
    $engine=$request['engine'];
    $meter=$request['meter'];
    $height=$request['height'];

    $manufacturer=$request['manufacturer'];
    $mYear=$request['mYear'];
    $dealer=$request['dealer'];
    $pYear=$request['pYear'];
    $operator=$request['operator'];


    //Validation Start

    $validator = \Validator::make($request->all(), [

        'crane_id'  =>   'required',
        'engine'    =>   'required|max:50',
        'meter'     =>   'required|max:8',
        'height'    =>   'required|max:8',

        'manufacturer'  =>   'required|max:100',
        'mYear'         =>   'required|max:4|min:4',
        'dealer'        =>   'required|max:100',
        'pYear'         =>   'required|max:4|min:4',
        'operator'      =>   'required|max:50',



    ], [

        'crane_id.required' =>  'Crane Type should be provided!',

        'engine.required' =>  'Engine no should be provided!',
        'engine.max'  =>  'Engine no must be less than 50 characters long.',

        'meter.required' =>  'Meter reading should be provided!',
        'meter.max'  =>  'Meter reading must be less than 8 characters long.',

        'height.required' =>  'Maximum height should be provided!',
        'height.max'  =>  'Maximum height must be less than 8 characters long.',

        'manufacturer.required' =>  'Manufacturer should be provided!',
        'manufacturer.max'  =>  'Manufacturer must be less than 100 characters long.',

        'mYear.required' =>  'Manufactured year should be provided!',
        'mYear.max'  =>  'Manufactured year must be 4 digits.',
        'mYear.min'  =>  'Manufactured year must be 4 digits.',

        'dealer.required' =>  'Dealer should be provided!',
        'dealer.max'  =>  'Ddaler must be less than 100 characters long.',

        'pYear.required' =>  'Purchase year should be provided!',
        'pYear.max'  =>  'Purchase year must be 4 digits.',
        'pYear.min'  =>  'Purchase year must be 4 digits.',

        'operator.required' =>  'Operator should be provided!',
        'operator.max'  =>  'Operator must be less than 50 characters long.'


    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);  //key-value pairs 
    }


    //Validation End


    $save=new CraneManage();


    $save->cranes_idcranes=$crane_id;
    $save->engine_no=$engine;
    $save->meter_reading=$meter;
    $save->maximum_height=$height;
    $save->manufacturer=$manufacturer;
    $save->manufactured_year=$mYear;
    $save->dealer=$dealer;
    $save->purchased_year=$pYear;
    $save->assigned_operator=$operator;

    $save->status = 1;


    $save->save();

    return response()->json(['success'=>'User Created']);

    
}
//Save Crane End




//Update Crane Start
    public function updateCrane(Request $request){

        $hiddenCraneId = $request['hiddenCraneId'];

        $engine=$request['engine'];
        $meter=$request['meter'];
        $height=$request['height'];
    
        $manufacturer=$request['manufacturer'];
        $mYear=$request['mYear'];
        $dealer=$request['dealer'];
        $pYear=$request['pYear'];
        $operator=$request['operator'];



        //Validation
        $validator = \Validator::make($request->all(), [

        'engine'    =>   'required|max:50',
        'meter'     =>   'required|max:8',
        'height'    =>   'required|max:8',

        'manufacturer'  =>   'required|max:100',
        'mYear'         =>   'required|max:4|min:4',
        'dealer'        =>   'required|max:100',
        'pYear'         =>   'required|max:4|min:4',
        'operator'      =>   'required|max:50',



    ], [


        'engine.required' =>  'Engine no should be provided!',
        'engine.max'  =>  'Engine no must be less than 50 characters long.',

        'meter.required' =>  'Meter reading should be provided!',
        'meter.max'  =>  'Meter reading must be less than 8 characters long.',

        'height.required' =>  'Maximum height should be provided!',
        'height.max'  =>  'Maximum height must be less than 8 characters long.',

        'manufacturer.required' =>  'Manufacturer should be provided!',
        'manufacturer.max'  =>  'Manufacturer must be less than 100 characters long.',

        'mYear.required' =>  'Manufactured year should be provided!',
        'mYear.max'  =>  'Manufactured year must be 4 digits.',
        'mYear.min'  =>  'Manufactured year must be 4 digits.',

        'dealer.required' =>  'Dealer should be provided!',
        'dealer.max'  =>  'Ddaler must be less than 100 characters long.',

        'pYear.required' =>  'Purchase year should be provided!',
        'pYear.max'  =>  'Purchase year must be 4 digits.',
        'pYear.min'  =>  'Purchase year must be 4 digits.',

        'operator.required' =>  'Operator should be provided!',
        'operator.max'  =>  'Operator must be less than 50 characters long.'
    
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }



        $update = CraneManage::find($hiddenCraneId);

        $update->engine_no=$engine;
        $update->meter_reading=$meter;
        $update->maximum_height=$height;
        $update->manufacturer=$manufacturer;
        $update->manufactured_year=$mYear;
        $update->dealer=$dealer;
        $update->purchased_year=$pYear;
        $update->assigned_operator=$operator;


        $update->save();

        return response()->json(['success'=>'Crane Updated']);
    }
//Update Crane End





//Delete Crane Start
    public function craneDelete(Request $request){
        $id=$request['id'];
        $update=CraneManage::find($id);

        $update->delete();

        return response()->json(['success'=>'Crane Deleted']);
    }

//Delete Crane End



}