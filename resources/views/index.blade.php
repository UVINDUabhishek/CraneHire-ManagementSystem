@include('includes/header_start')

<!--Morris Chart CSS -->
<link rel="stylesheet" href="assets/plugins/morris/morris.css">
<meta name="csrf-token" content="{{ csrf_token() }}" />

@include('includes/header_end')
<nav>
    <!-- Page title -->
    <ul class="list-inline menu-left mb-0">
        <li class="list-inline-item">
            <button type="button" class="button-menu-mobile open-left waves-effect">
                <i class="ion-navicon"></i>
            </button>
        </li>
        <li class="hide-phone list-inline-item app-search">
            <h3 class="page-title">{{$title}}</h3>
        </li>
    </ul>

    <div class="clearfix"></div>
</nav>

</div>
<!-- Top Bar End -->

<!-- ==================
     PAGE CONTENT START
     ================== -->


<div class="page-content-wrapper">


    {{--<div class="header-bg">
        <h3 align="center">Daily Statistics</h3>

    </div>--}}

    <!--Background Color-->
        {{--<div class="accountbg" style="background: linear-gradient(to bottom, rgb(6, 75, 92) 0%, #4096ee 100%);"> </div>--}}

        <!--Background Image-->
    {{-- <div class="accountbg" style="background-image:url('assets/images/background 1.jpg')"> </div>--}}









</div> <!-- Page content Wrapper -->

</div> <!-- content -->

@include('includes/footer_start')

<!--Morris Chart-->
<script src="assets/plugins/morris/morris.min.js"></script>
<script src="assets/plugins/raphael/raphael-min.js"></script>

<script src="assets/pages/dashborad.js"></script>



@include('includes/footer_end')