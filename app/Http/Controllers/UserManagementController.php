<?php

namespace App\Http\Controllers;

use App\UserRole;
use App\User;
use App\Http\Controllers\Controller;
use http\Env\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserManagementController extends Controller
{

    public function userManagementFunction(){

        $users = User::where('role', '!=', 'Admin')->get();
        $userRoles = UserRole::whereIn('iduser_role',[2,3,4,5])->get(); //Get users where User Roles are 2 to 5

        return view('Main_files.userManagement',['title'=>'User Management', 'users'=>$users, 'userRoles'=>$userRoles]);
    }

   //Save User Start
   public function saveUserByAdmin(Request $request){

    $fName=$request['fName'];
    $lName=$request['lName'];
    $contactNo=$request['contactNo'];
    $account=$request['account'];
    $password=$request['password'];
    $roleId = $request['roleId']; // ID
    $roleText = $request['role'];  // Role


//Validation Start

    $validator = \Validator::make($request->all(), [

        'fName'      =>   'required|max:50',
        'lName'      =>   'required|max:50',
        'contactNo'  =>   'required|max:10|min:10',
        'account'    =>   'required|email',
        'password'   =>   'required|min:4',
        'roleId'     =>   'required',


    ], [
        'fName.required' =>  'First Name should be provided!',
        'fName.max'  =>  'First Name must be less than 50 characters long.',

        'lName.required' =>  'Last Name should be provided!',
        'lName.max'  =>  'Last Name must be less than 50 characters long.',

        'contactNo.required' =>  'Contact Number should be provided!',
        'contactNo.max'  =>  'Contact Number must be 10 numbers.',
        'contactNo.min'  =>  'Contact Number must be 10 numbers.',

        'account.required'  =>  'Email should be provided!',
        'account.email'  =>  'Email format is invalid!',

        'password.required' =>  'Password should be provided!',
        'password.min'  =>  'Password must be include minimum 8 characters.',

        'roleId.required' => 'Role should be provided!'


    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);  //key-value pairs 
    }


//Validation End




    $advanceEncryption = (new  \App\MyResources\AdvanceEncryption($password,"Nova6566", 256));



    $save=new User();

//$save->name=strtoupper($test);

    $save->first_name=$fName;
    $save->last_name=$lName;
    $save->contact_no=$contactNo;
    $save->account=$account;
    $save->password=$advanceEncryption->encrypt();
    $save->status = 1;
    $save->role = $roleText; 
    $save->user_role_iduser_role = $roleId;


    $save->save();

    return response()->json(['success'=>'User Created']);

    
}
//Save User End





//Update User Start
    public function updateUser(Request $request){

        $hiddenUserId = $request['hiddenUserId'];

        $firstName = $request['firstName'];
        $lastName = $request['lastName'];
        $contactNo = $request['contactNo'];
        $account = $request['account'];
        $roleText = $request['roleName'];  // Role Name
        $roleId = $request['roleId']; // ID



        //Validation
        $validator = \Validator::make($request->all(), [


            'firstName'  =>   'required|max:50',
            'lastName'   =>   'required|max:50',
            'contactNo'  =>   'required|max:10|min:4',
            'account'    =>   'required|email',
            'roleId'    =>   'required',
    
    
        ], [
            'firstName.required' =>  'First Name should be provided!',
            'firstName.max'  =>  'First Name must be less than 50 characters long.',
    
            'lastName.required' =>  'Last Name should be provided!',
            'lastName.max'  =>  'Last Name must be less than 50 characters long.',
    
            'contactNo.required' =>  'Contact Number should be provided!',
            'contactNo.max'  =>  'Contact Number must be 10 numbers.',
            'contactNo.min'  =>  'Contact Number must be 10 numbers.',
    
            'account.required'  =>  'Email should be provided!',
            'account.email'  =>  'Email format is invalid!',
    
            'roleId.required' => 'Role should be provided!'
    
        ]);




        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }



        $update = User::find($hiddenUserId);

        $update->first_name=$firstName;
        $update->last_name=$lastName;
        $update->contact_no=$contactNo;
        $update->account=$account;
        $update->role = $roleText; // save role
        $update->user_role_iduser_role = $roleId; // save foreign key

        $update->save();

        return response()->json(['success'=>'User Updated']);
    }
//Update User End





}

