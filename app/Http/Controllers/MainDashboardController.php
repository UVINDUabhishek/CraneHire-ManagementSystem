<?php


namespace App\Http\Controllers;


use App\Job;
use App\Maintenance;
use App\CraneManage;
use App\Http\Controllers\Controller;
use http\Env\Response;
use Illuminate\Http\Request;

class MainDashboardController extends Controller
{

    public function dashboardIndex(){


        $totalJobs = Job::count();
        $completedJobs = Job::where('status', 1)->count();

        $completedMaintenance = Maintenance::where('status', 1)->count();

        $totalCranes = CraneManage::count();

        return view('main_files.dashboard',['title'=>'Dashboard', 'totalJobs'=>$totalJobs, 'completedJobs'=>$completedJobs, 'completedMaintenance'=>$completedMaintenance, 'totalCranes'=>$totalCranes]);
    }

}
