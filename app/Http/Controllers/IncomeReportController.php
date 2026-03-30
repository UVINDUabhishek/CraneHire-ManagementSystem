<?php


namespace App\Http\Controllers;

use App\Invoice;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomeReportController extends Controller
{

    public function incomeReportIndex(Request $request){

        $startDate = $request['startDate'];
        $endDate = $request['endDate'];


        $query = Invoice::query();

        if (!empty($startDate) && !empty($endDate)) {

            $startDate = date('Y-m-d', strtotime($request['startDate']));
            $endDate = date('Y-m-d', strtotime($request['endDate']));

            $query = $query->whereBetween('date', [$startDate, $endDate]); //filter from date
        }


        $invoices = $query->get();


        
        return view('\reports.incomeReport', ['title' => 'Income Report - Skylift (PVT) Ltd' , 'invoices'=>$invoices]);


    }

    


}
