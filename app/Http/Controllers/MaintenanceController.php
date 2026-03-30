<?php


namespace App\Http\Controllers;

use App\Maintenance;
use App\CraneManage;
use App\Http\Controllers\Controller;
use http\Env\Response;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{

    public function maintenanceFunction(){

        
        $maintenances = Maintenance::with('managecrane.crane')->get();
        $managecranes = CraneManage::whereIn('status',[1])->get();


        return view('Main_files.maintenance',['title'=>'Maintenance', 'maintenances'=>$maintenances, 'managecranes'=>$managecranes]);
    }




    //Save Maintenance Start
   public function saveCard(Request $request){


    $crane=$request['crane'];
    $date=$request['date'];
    $description=$request['description'];
    $meter=$request['meter'];
    $estimatedStart=$request['estimatedStart'];
    $estimatedEnd=$request['estimatedEnd'];


    //Validation Start

    $validator = \Validator::make($request->all(), [

        'crane'          =>   'required',
        'date'           =>   'required',
        'description'    =>   'required|max:100',
        'meter'          =>   'required',
        'estimatedStart' =>   'required',
        'estimatedEnd'   =>   'required',



    ], [

        'crane.required' =>  'Crane should be provided!',

        'date.required' =>  'Date should be provided!',

        'description.required' =>  'Description should be provided!',
        'description.max'  =>  'Description must be less than 100 characters long.',

        'meter.required' =>  'Meter reading should be provided!',

        'estimatedStart.required' =>  'Estimated start should be provided!',

        'estimatedEnd.required' =>  'Estimated end should be provided!'




    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);  //key-value pairs 
    }


    //Validation End


    $save=new Maintenance();



    $save->crane_management_idcrane_management=$crane;
    $save->date=$date;
    $save->description=$description;
    $save->meter=$meter;
    $save->estimated_start=$estimatedStart;
    $save->estimated_end=$estimatedEnd;
    $save->status=0;



    $save->save();

    return response()->json(['success'=>'Card Created']);

    
    }

//Save Maintenance End








    
//Update Maintenance Start
    public function updateMaintainCard(Request $request){

        $hiddenCardId = $request['hiddenCardId'];


        $crane=$request['crane'];
        $description=$request['description'];
        $meter=$request['meter'];
        $estimatedEnd=$request['estimatedEnd'];


        //Validation
        $validator = \Validator::make($request->all(), [

        'estimatedStart'   =>   'required',
        'estimatedEnd'     =>   'required',

    ], [

        'estimatedStart.required' =>  'Estimated start date should be provided!',

        'estimatedEnd.required' =>  'Estimated end date should be provided!'


        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        
        $update = Maintenance::find($hiddenCardId);

        $update->crane_management_idcrane_management=$crane;
        $update->description=$description;
        $update->meter=$meter;
        $update->estimated_end=$estimatedEnd;

        $update->save();

        return response()->json(['success'=>'Card Updated']);
    }
//Update Maintenance End




//Complete Maintenance Start

    public function completeCard(Request $request){


        $id=$request['id'];
        $card = Maintenance::find($id);


        $card->status = 1;
        $card->save();



        return response()->json(['success'=>'Card Completed']);
    }
    

//Complete Maintenance End



}