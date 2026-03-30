<?php

namespace App\Http\Controllers;

use App\User;
use App\CraneManage;
use App\Customer;
use App\Quotation;

use Illuminate\Http\Request;

class StatusController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function activateDeactivate(Request $request)
    {

        $id = $request['id'];
        $table = $request['table'];




        if ($table == "master_user") {

            $table = User::find($id);
            if ($table->status == 1) {
                $table->status = 0;
            }

            else {
                $table->status = 1;
            }
            $table->update();
        }





        if ($table == "crane_management") {

            $table = CraneManage::find($id);
            if ($table->status == 1) {
                $table->status = 0;
            }

            else {
                $table->status = 1;
            }
            $table->update();
        }




        
        if ($table == "customer") {

            $table = Customer::find($id);
            if ($table->status == 1) {
                $table->status = 0;
            }

            else {
                $table->status = 1;
            }
            $table->update();
        }






        if ($table == "quotation") {

            $table = Quotation::find($id);
            if ($table->status == 1) {
                $table->status = 0;
            }

            else {
                $table->status = 1;
            }
            $table->update();
        }



        


    }
}
