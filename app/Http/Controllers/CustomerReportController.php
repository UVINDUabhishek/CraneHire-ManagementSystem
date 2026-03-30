<?php


namespace App\Http\Controllers;

use App\Customer;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerReportController extends Controller
{

    public function customerReportIndex(Request $request){


        $customers = Customer::get();

        // $startDate = $request['startDate'];
        // $endDate = $request['endDate'];


        // $query = Customer::query();

        // if (!empty($startDate) && !empty($endDate)) {

        //     $startDate = date('Y-m-d', strtotime($request['startDate']));
        //     $endDate = date('Y-m-d', strtotime($request['endDate']));

        //     $query = $query->whereBetween('date', [$startDate, $endDate]); //filter from date
        // }


        // $customers = $query->get();


        
        return view('\reports.customerReport', ['title' => 'Customers Report - Skylift (PVT) Ltd' , 'customers'=>$customers]);
    }

}