<!-- Loader -->
<div id="preloader">
    <div id="status">
        <div class="spinner"></div>
    </div>
</div>

<!-- Begin page -->
<div id="wrapper">

    <!-- ========== Left Sidebar Start ========== -->
    <div class="left side-menu">

        <!-- LOGO -->
        <div class="topbar-left">
            <div class="">
                <!--<a href="index" class="logo text-center">Fonik</a>-->

                <a href="{{ URL::asset('index')}}" class="logo"><img src="{{ URL::asset('assets/images/crane_logo.png')}}"
                                                                     height="60" alt="crane_logo"></a>

            </div>
        </div>

        <div class="sidebar-inner slimscrollleft">
            <div id="sidebar-menu">

                <ul>

                    <!-- Main start -->

                    <li class="menu-title">Main</li>
                        <!-- 1 -->
                        <li>
                            <a href="index" class="waves-effect"><i class="fa fa-area-chart"></i><span>Dashboard</span></a>
                        </li>

                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1)
                        <!-- 2 -->
                        <li>
                            <a href="adminAccount" class="waves-effect"><i class="fa fa-shield"></i><span>Admin Account</span></a>
                        </li>
                    @endif



                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==2 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==3 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==4)

                    <li class="menu-title">Management</li>

                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1)
                        <!-- 3 -->
                        <li>
                            <a href="userManagement" class="waves-effect"><i class="fa fa-users"></i><span>User Management</span></a>
                        </li>
                    @endif


                        <!-- 4 -->
                        <li>
                            <a href="craneManagement" class="waves-effect"><i class="fa fa-cogs"></i><span>Crane Management</span></a>
                        </li>
                    @endif



                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==2 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==3 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==5)

                    <li class="menu-title">Operation</li>

                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==2 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==3)
                        <!-- 5 -->
                        <li>
                            <a href="customer" class="waves-effect"><i class="fa fa-user"></i><span>Customer</span></a>
                        </li>
                    @endif

                        <!-- 6 -->
                        <li>
                            <a href="quotation" class="waves-effect"><i class="fa fa-book"></i><span>Quotation</span></a>
                        </li>
                        <!-- 7 -->
                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==2 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==3)
                        <li>
                            <a href="jobCard" class="waves-effect"><i class="fa fa-clipboard"></i><span>Job Card</span></a>
                        </li>
                    @endif
                    
                    @endif


                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==5)

                    <li class="menu-title">Finance</li>
                        <!-- 8 -->
                        <li>
                            <a href="invoice" class="waves-effect"><i class="fa fa-money"></i><span>Invoice</span></a>
                        </li>

                    @endif
                    
                    
                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==4)

                    <li class="menu-title">Maintenance Scheduling</li>
                        <!-- 9 -->
                        <li>
                            <a href="maintenance" class="waves-effect"><i class="fa fa-wrench"></i><span>Maintenance</span></a>
                        </li>
                    @endif


                    
                    
                    <li class="menu-title">Reports</li>

                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==2 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==5)
                    
                        <!-- 10 -->
                        <li>
                            <a href="incomeReport" class="waves-effect"><i class="fa fa-file-text-o"></i><span>Income Report</span></a>
                        </li>
                    @endif



                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==2 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==5)

                        <!-- 12 -->
                        <li>
                            <a href="customerReport" class="waves-effect"><i class="fa fa-file-text-o"></i><span>Customer Report</span></a>
                        </li>
                    @endif

                    

                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==3 ||
                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==4)

                        <!-- 13 -->
                        <li>
                            <a href="maintenanceReport" class="waves-effect"><i class="fa fa-file-text-o"></i><span>Maintenance Report</span></a>
                        </li>
                    @endif

                    <!-- Main end -->




                </ul>

            </div>




            <div class="clearfix"></div>

        </div> <!-- end sidebarinner -->
    </div> <!-- Left Sidebar End -->