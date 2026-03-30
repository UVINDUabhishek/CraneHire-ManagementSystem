<?php


namespace App\Http\Controllers;
use App\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use http\Env\Response;
use Illuminate\Http\Request;

class AdminAccountController extends Controller
{

    public function AdminAccountFunction(){

        $users = Auth::user();

        return view('main_files.adminAccount', ['title'=>'Admin Account', 'users' => $users]);
    }

    public function getUserInformation(Request $request){

        return User::find($request['profile']);
    
    }


    public function updateUserInformation(Request $request) {


        $validator = \Validator::make($request->all(), [

            'fName' => 'required|max:115',
            'lName' => 'required|max:115',
            'email' => 'required',
            'contactNo' => 'required|min:10|max:10',



        ], [
            'fName.required' => 'First Name should be provided!',
            'fName.max' => 'First Name must be less than 120 characters.',

            'lName.required' => 'Last Name should be provided!',
            'lName.max' => 'Last Name must be less than 120 characters.',


            'contactNo.required' => 'Contact No should be provided!',
            'contactNo.max' => 'Contact No must be at most 10 numbers.',
            'contactNo.min' => 'Contact No must be at least 10 numbers.',


            'email.required' => 'Email Address should be provided!',


        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);

        }




        $updateUser=User::find(Auth::user()->idmaster_user);
        $updateUser->first_name=$request['fName'];
        $updateUser->last_name=$request['lName'];
        $updateUser->account=$request['email'];
        $updateUser->contact_no=$request['contactNo'];


        $updateUser->save();

        return response()->json(['success'=>'']);
    }





//Change Password Start

    public function changePassword(Request $request) {


            $validator = \Validator::make($request->all(), [

                'newPassword' => 'required',
                'confirmPassword' => 'required',

            ], [

                'newPassword.required' => 'New Password should be provided!',

                'confirmPassword.required' => 'Confirm Password should be provided!',


            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()]);
            }


            $advanceEncryption=(new  \App\MyResources\AdvanceEncryption($request->get('newPassword'),"Nova6566",256));


            
            $changePassword=User::find(Auth::user()->idmaster_user);
            $changePassword->password= $advanceEncryption->encrypt();

            $changePassword->save();

            return response()->json(['success'=>'Saved']);


    }
//Change Password End

    

}
