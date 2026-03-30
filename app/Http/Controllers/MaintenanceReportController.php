<?php


namespace App\Http\Controllers;

use App\Maintenance;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceReportController extends Controller
{

    public function maintenanceReportIndex(Request $request){

        $startDate = $request['startDate'];
        $endDate = $request['endDate'];

        $query = Maintenance::query();

        if (!empty($startDate) && !empty($endDate)) {

            $startDate = date('Y-m-d', strtotime($request['startDate']));
            $endDate = date('Y-m-d', strtotime($request['endDate']));

            $query = $query->whereBetween('date', [$startDate, $endDate]); //filter from date
        }


        $cards = $query->get();


        
        return view('\reports.maintenanceReport', ['title' => 'Maintenance Report - Skylift (PVT) Ltd' , 'cards'=>$cards]);


    }



}
