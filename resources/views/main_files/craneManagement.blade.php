@include('includes/header_start')

<link href="{{ URL::asset('assets/plugins/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{ URL::asset('assets/plugins/datatables/buttons.bootstrap4.min.css')}}" rel="stylesheet" type="text/css"/>
<!-- Responsive datatable examples -->
<link href="{{ URL::asset('assets/plugins/datatables/responsive.bootstrap4.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{ URL::asset('assets/plugins/sweet-alert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css">

<!-- Plugins css -->
<link href="{{ URL::asset('assets/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{ URL::asset('assets/plugins/bootstrap-touchspin/css/jquery.bootstrap-touchspin.min.css')}}" rel="stylesheet"/>
<link href="{{ URL::asset('assets/css/custom_checkbox.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{ URL::asset('assets/css/jquery.notify.css')}}" rel="stylesheet" type="text/css">
<link href="{{ URL::asset('assets/css/mdb.css')}}" rel="stylesheet" type="text/css">

<meta name="csrf-token" content="{{ csrf_token() }}"/>


@include('includes/header_end')

<!-- Page title -->
<ul class="list-inline menu-left mb-0">
    <li class="list-inline-item">
        <button type="button" class="button-menu-mobile open-left waves-effect">
            <i class="ion-navicon"></i>
        </button>
    </li>
    <li class="hide-phone list-inline-item app-search">
        <h3 class="page-title">{{ $title }}</h3>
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
    <div class="container-fluid">
        <div class="col-lg-12">
            <div class="card m-b-20">
                <div class="card-body">

                @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                    \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==2)
                    
                    <div class="row">

                        <div class="col-lg-8">
                        </div>

                        <div class="col-lg-4">
                            <button type="button" class="btn btn-primary float-right"
                                    data-toggle="modal"  data-target="#addCraneModal" >
                                Add Crane
                            </button>
                        </div>

                    </div>
                
                @endif



                <br/>




             <!--Data Table Start-->

                    <div class="table-rep-plugin">
                        <div class="table-responsive b-0" data-pattern="priority-columns">


                            <table id="datatable"   class="table table-striped table-bordered"
                                   cellspacing="0"
                                   width="100%">

                                <thead>
                                    <tr>
                                        <th>CRANE NO</th>
                                        <th>CRANE CATEGORY</th>
                                        <th>CRANE TYPE</th>
                                        <th>ENGINE NO</th>
                                        <th>OPERATOR</th>
                                        <th>STATUS</th>
                                        <th>OPTIONS</th>
                                    </tr>
                                </thead>

                                <tbody>

                                @if(isset($allcranes))
                                    @if(count($allcranes)>0)
                                        @foreach($allcranes as $allcrane)

                                            <tr>
                                                <td>CRN-{{$allcrane->idcrane_management}}</td>

                                                <td>{{$allcrane->crane ? $allcrane->crane->category : 'N/A' }}</td>

                                                <td>{{$allcrane->crane ? $allcrane->crane->type : 'N/A' }}</td>

                                                <td>{{$allcrane->engine_no }}</td>

                                                <td>{{$allcrane->assigned_operator}}</td>



                                <!--Status Start-->
                                                @if($allcrane->status == 1)
                                                    <td>
                                                        <p>
                                                            <input type="checkbox"
                                                                   onchange="adMethod('{{ $allcrane->idcrane_management}}','crane_management')"
                                                                   id="{{"c".$allcrane->idcrane_management}}" checked
                                                                   switch="none"/>
                                                            <label for="{{"c".$allcrane->idcrane_management}}"
                                                                   data-on-label="On"
                                                                   data-off-label="Off"></label>
                                                        </p>
                                                    </td>

                                                @else
                                                    <td>
                                                        <p>
                                                            <input type="checkbox"
                                                                   onchange="adMethod('{{ $allcrane->idcrane_management}}','crane_management')"
                                                                   id="{{"c".$allcrane->idcrane_management}}"
                                                                   switch="none"/>
                                                            <label for="{{"c".$allcrane->idcrane_management}}"
                                                                   data-on-label="On"
                                                                   data-off-label="Off"></label>
                                                        </p>
                                                    </td>

                                                @endif

                                     <!--Status End-->

                                            

                                     <!--Options Start-->
                                                <td>

                                                    <p>

                                                        <button type="button" title="View"
                                                                class="btn btn-sm btn-default  waves-effect waves-light"
                                                                data-toggle="modal"

                                                                data-category="{{$allcrane->crane->category }}"
                                                                data-type="{{ $allcrane->crane->type }}"
                                                                data-engine="{{ $allcrane->engine_no }}"
                                                                data-meter="{{ $allcrane->meter_reading }}"
                                                                data-height="{{ $allcrane->maximum_height }}"
                                                                data-manufacturer="{{ $allcrane->manufacturer }}"
                                                                data-mYear="{{ $allcrane->manufactured_year }}"
                                                                data-dealer="{{ $allcrane->dealer }}"
                                                                data-pYear="{{ $allcrane->purchased_year }}"
                                                                data-operator="{{ $allcrane->assigned_operator }}"


                                                                id="viewCraneID"
                                                                data-target="#viewCraneModal">
                                                            <i class="fa fa-eye"></i>
                                                        </button>


                                                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                                                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==2)


                                                        <button type="button"
                                                                class="btn btn-sm btn-warning  waves-effect waves-light"
                                                                data-toggle="modal"


                                                                data-id="{{ $allcrane->idcrane_management }}"                                                            
                                                                data-engine="{{ $allcrane->engine_no }}"
                                                                data-meter="{{ $allcrane->meter_reading }}"
                                                                data-height="{{ $allcrane->maximum_height }}"
                                                                data-manufacturer="{{ $allcrane->manufacturer }}"
                                                                data-myear="{{ $allcrane->manufactured_year }}"
                                                                data-dealer="{{ $allcrane->dealer }}"
                                                                data-pyear="{{ $allcrane->purchased_year }}"
                                                                data-operator="{{ $allcrane->assigned_operator }}"

                                                                id="uCraneID"
                                                                data-target="#updateCraneModal"><i
                                                                    class="fa fa-edit"></i>
                                                        </button>

                                                        {{-- <button type="button"
                                                                class="btn btn-sm btn-danger  waves-effect waves-light"
                                                                onclick="deleteCrane({{ $allcrane->idcrane_management }})">
                                                            <i class="fa fa-trash"></i>
                                                        </button> --}}

                                                    @endif


                                                    
                                                    </p>

                                                </td>
                                       <!--Options End-->


                                            </tr>


                                        @endforeach
                                    @endif
                                @endif

                                </tbody>

                            </table>

                        </div>
                    </div>


              <!--Data Table End-->





                </div>
            </div>
        </div>
    </div> <!-- container -->

</div> <!-- Page content Wrapper -->

</div> <!-- content -->








<!-- Add Crane Modal Start-->
<div class="modal fade" id="addCraneModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Add Crane</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">
           
                <div class="row">

                    <div class="col-lg-6">

                        
                        <div class="form-group">
                            <label>Crane Type<span style="color: red">*</span></label>
                            <select  onchange="showAmount(this.value)" class="form-control" name="crane_id" id="crane_id" required>
                                <option disabled value="" selected>Crane Type</option>
                                @if(isset($cranes))
                                    @foreach($cranes as $crane)
                                        <option value="{{$crane->idcranes}}" > {{"$crane->category"}} - {{"$crane->type"}} </option>
                                    @endforeach
                                @endif

                            </select>

                            <small class="text-danger" id="craneError"></small>

                        </div>


                        <div class="form-group">
                            <label>Engine No <span style="color:red">*</span> </label>
                            <input type="text" class="form-control" name="engine no"
                                id="engine" required placeholder="Engine No" />
                            <span class="text-danger" id="engineError"></span>
                        </div>


                        <div class="form-group">
                            <label>Meter Reading <span style="color:red">*</span> </label>
                            <input type="number" class="form-control" name="meter reading"
                                id="meter" required placeholder="Meter Reading" />
                            <span class="text-danger" id="meterError"></span>
                        </div>


                        <div class="form-group">
                            <label>Maximum Height <span style="color:red">*</span> </label>
                            <input type="number" class="form-control" name="maximum height"
                                id="height" required placeholder="Maximum Height (m)" />
                            <span class="text-danger" id="heightError"></span>
                        </div>

                        <div class="form-group">
                            <label>Operator <span style="color:red">*</span> </label>
                            <input type="text" class="form-control" name="operator"
                                id="operator" required placeholder="Operator" />
                            <span class="text-danger" id="operatorError"></span>
                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="form-group">
                            <label>Manufacturer <span style="color:red">*</span> </label>
                            <input type="text" class="form-control" name="manufacturer"
                                id="manufacturer" required placeholder="Manufacturer" />
                            <span class="text-danger" id="manufacturerError"></span>
                        </div>

                        <div class="form-group">
                            <label>Manufacturing Year <span style="color:red">*</span> </label>
                            <input type="number" class="form-control" name="manufacturing year"
                                id="mYear" required placeholder="Manufacturing Year" min="2000" max="2080" step="1" />
                            <span class="text-danger" id="mYearError"></span>
                        </div>

                        <div class="form-group">
                            <label>Dealer <span style="color:red">*</span> </label>
                            <input type="text" class="form-control" name="manufacturing year"
                                id="dealer" required placeholder="Dealer" />
                            <span class="text-danger" id="dealerError"></span>
                        </div>

                        <div class="form-group">
                            <label>Purchase Year <span style="color:red">*</span> </label>
                            <input type="number" class="form-control" name="purchase year"
                                id="pYear" required placeholder="Purchase Year" min="2000" max="2080" step="1" />
                            <span class="text-danger" id="pYearError"></span>
                        </div>


                        <label style="color:white">.</label>
                        <div class="form-group">
                            <button type="button"  class="btn btn-primary float-right"
                                    onclick="saveCrane()" >
                            Save Crane
                            </button>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>
<!-- Add Crane Modal End-->







<!--View Crane modal Start-->
<div class="modal fade" id="viewCraneModal" tabindex="-1" role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Crane Details</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">

                <div class="form-group">

                    <div class="row">

                        <div class="col-lg-6">

                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Category</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewCategory" readonly>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Type</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewType" readonly>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Engine No</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewEngine" readonly>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Meter Reading</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewMeter" readonly>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Maximum Height (m)</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewHeight" readonly>
                                </div>
                            </div>
                        
                        </div>

                        <div class="col-lg-6">

                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Manufacturer</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewManufacturer" readonly>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Manufactured Year</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewmYear" readonly>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Dealer</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewDealer" readonly>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Purchase Year</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewpYear" readonly>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Assigned Operator</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewOperator" readonly>
                                </div>
                            </div>
                        
                        </div>

                    </div>

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-md btn-outline-primary waves-effect float-right" data-dismiss="modal" >Close</button>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

<!--View Crane modal End-->








<!-- Update Crane Modal Start-->
<div class="modal fade" id="updateCraneModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Update Crane</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">

                <div class="row">

                    <div class="col-lg-6">


                        <div class="form-group">
                            <label>Engine No</label>

                            <input type="hidden" id="hiddenCraneId" name="hiddenCraneId">

                            <input type="text" class="form-control" name="updateEngine"
                                id="updateEngine" required placeholder="Engine No"/>
                            <span class="text-danger" id="updateEngineError"></span>
                        </div>

                        <div class="form-group">
                            <label>Meter Reading</label>
                            <input type="text" class="form-control" name="updateMeter"
                                id="updateMeter" required placeholder="Meter Reading"/>
                            <span class="text-danger" id="updateMeterError"></span>
                        </div>

                        <div class="form-group">
                            <label>Maximum Height</label>
                            <input type="text" class="form-control" name="updateHeight"
                                id="updateHeight" required placeholder="Maximum Height"/>
                            <span class="text-danger" id="updateHeightError"></span>
                        </div>

                        <div class="form-group">
                            <label>Operator</label>
                            <input type="text" class="form-control" name="updateOperator"
                                id="updateOperator" required placeholder="Assigned Operator"/>
                            <span class="text-danger" id="updateOperatorError"></span>
                        </div>


                    </div>

                    <div class="col-lg-6">

                        <div class="form-group">
                            <label>Manufacturer</label>
                            <input type="text" class="form-control" name="updateManufacturer"
                                id="updateManufacturer" required placeholder="Manufacturer"/>
                            <span class="text-danger" id="updateManufacturerError"></span>
                        </div>

                        <div class="form-group">
                            <label>Manufactured Year</label>
                            <input type="text" class="form-control" name="updatemYear"
                                id="updatemYear" required placeholder="Manufactured Year"/>
                            <span class="text-danger" id="updatemYearError"></span>
                        </div>

                        <div class="form-group">
                            <label>Dealer</label>
                            <input type="text" class="form-control" name="updateDealer"
                                id="updateDealer" required placeholder="Dealer"/>
                            <span class="text-danger" id="updateDealerError"></span>
                        </div>

                        <div class="form-group">
                            <label>Purchase Year</label>
                            <input type="text" class="form-control" name="updatepYear"
                                id="updatepYear" required placeholder="Purchase Year"/>
                            <span class="text-danger" id="updatepYearError"></span>
                        </div>

                        

                    </div>

                </div>

                <div class="form-group">
                    <button type="button"  class="btn btn-primary float-right"
                            onclick="updateCrane()" >
                        Update Crane</button>
                </div>

            </div>

        </div>

    </div>
</div>
<!-- Update Crane Modal End-->







@include('includes/footer_start')

<!-- Plugins js -->
<script src="{{ URL::asset('assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js')}}"></script>
<script src="{{ URL::asset('assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js')}}"></script>
<script src="{{ URL::asset('assets/plugins/select2/js/select2.min.js')}}" type="text/javascript"></script>
<script src="{{ URL::asset('assets/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js')}}" type="text/javascript"></script>
<script src="{{ URL::asset('assets/plugins/bootstrap-filestyle/js/bootstrap-filestyle.min.js')}}" type="text/javascript"></script>
<script src="{{ URL::asset('assets/plugins/bootstrap-touchspin/js/jquery.bootstrap-touchspin.min.js')}}"
        type="text/javascript"></script>

<!-- Plugins Init js -->
<script src="{{ URL::asset('assets/pages/form-advanced.js')}}"></script>

<!-- Required datatable js -->
<script src="{{ URL::asset('assets/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{ URL::asset('assets/plugins/datatables/dataTables.bootstrap4.min.js')}}"></script>
<!-- Buttons examples -->
<script src="{{ URL::asset('assets/plugins/datatables/dataTables.buttons.min.js')}}"></script>
<script src="{{ URL::asset('assets/plugins/datatables/buttons.bootstrap4.min.js')}}"></script>
<script src="{{ URL::asset('assets/plugins/datatables/jszip.min.js')}}"></script>
<script src="{{ URL::asset('assets/plugins/datatables/pdfmake.min.js')}}"></script>
<script src="{{ URL::asset('assets/plugins/datatables/vfs_fonts.js')}}"></script>
<script src="{{ URL::asset('assets/plugins/datatables/buttons.html5.min.js')}}"></script>
<script src="{{ URL::asset('assets/plugins/datatables/buttons.print.min.js')}}"></script>
<script src="{{ URL::asset('assets/plugins/datatables/buttons.colVis.min.js')}}"></script>
<!-- Responsive examples -->
<script src="{{ URL::asset('assets/plugins/datatables/dataTables.responsive.min.js')}}"></script>
<script src="{{ URL::asset('assets/plugins/datatables/responsive.bootstrap4.min.js')}}"></script>

<script src="{{ URL::asset('assets/plugins/sweet-alert2/sweetalert2.min.js')}}"></script>
<script src="{{ URL::asset('assets/pages/sweet-alert.init.js')}}"></script>

<!-- Datatable init js -->
<script src="{{ URL::asset('assets/pages/datatables.init.js')}}"></script>

<!-- Parsley js -->
<script type="text/javascript" src="{{ URL::asset('assets/plugins/parsleyjs/parsley.min.js')}}"></script>
<script src="{{ URL::asset('assets/js/bootstrap-notify.js')}}"></script>
<script src="{{ URL::asset('assets/js/jquery.notify.min.js')}}"></script>

<script type="text/javascript">
    $(document).ready(function () {
        $('form').parsley();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

    });

    $(document).on("wheel", "input[type=number]", function (e) {
        $(this).blur();
    });

    //Change Status
    function adMethod(dataID, tableName) {

        $.post('activateDeactivate', {id: dataID, table: tableName}, function (data) {

        });
    }











//Save Crane Start
    function saveCrane() {

        var crane_id=$("#crane_id").val();
        var engine=$("#engine").val();
        var meter=$("#meter").val();
        var height=$("#height").val();
        var manufacturer=$("#manufacturer").val();
        var mYear=$("#mYear").val();
        var dealer=$("#dealer").val();
        var pYear=$("#pYear").val();
        var operator=$("#operator").val();


        $.post('saveCrane', {

            crane_id:crane_id,
            engine:engine,
            meter:meter,
            height:height,
            manufacturer:manufacturer,
            mYear:mYear,
            dealer:dealer,
            pYear:pYear,
            operator:operator


        },function (data) {

            if (data.errors != null) { //If there is validation errors
                
                if(data.errors.crane_id){
                    var p = document.getElementById('craneError');
                    p.innerHTML = data.errors.crane_id[0];
                }
                
                if(data.errors.engine){
                    var p = document.getElementById('engineError');
                    p.innerHTML = data.errors.engine[0];
                }

                if(data.errors.meter){
                    var p = document.getElementById('meterError');
                    p.innerHTML = data.errors.meter[0];
                }

                if(data.errors.height){
                    var p = document.getElementById('heightError');
                    p.innerHTML = data.errors.height[0];
                }

                if(data.errors.manufacturer){
                    var p = document.getElementById('manufacturerError');
                    p.innerHTML = data.errors.manufacturer[0];
                }

                if(data.errors.mYear){
                    var p = document.getElementById('mYearError');
                    p.innerHTML = data.errors.mYear[0];
                }

                if(data.errors.dealer){
                    var p = document.getElementById('dealerError');
                    p.innerHTML = data.errors.dealer[0];
                }

                if(data.errors.pYear){
                    var p = document.getElementById('pYearError');
                    p.innerHTML = data.errors.pYear[0];
                }

                if(data.errors.operator){
                    var p = document.getElementById('operatorError');
                    p.innerHTML = data.errors.operator[0];
                }


            }


            if(data.success != null){ //if there is no errors
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'CRANE SAVED',
                    autoHide: true, //true | false
                    delay: 1500, //number ms
                    position: {
                        x: "right",
                        y: "top"
                    },
                    icon: '<img src="{{ URL::asset('assets/images/correct.png')}}" />',
                    message: data.success,
                });


                setTimeout(function () {
                    location.reload();
                }, 1500);

            }

        })

    }
    //Save Crane End






//View Crane Details Start

    $(document).on('click', '#viewCraneID', function () { //after clicking the button which id is viewCraneID , call this function

        var category = $(this).data("category");
        var type = $(this).data("type");
        var engine = $(this).data("engine");
        var meter = $(this).data("meter");
        var height = $(this).data("height");
        var manufacturer = $(this).data("manufacturer");
        var mYear = $(this).data("myear");
        var dealer = $(this).data("dealer");
        var pYear = $(this).data("pyear");
        var operator = $(this).data("operator");


        $("#viewCategory").val(category);
        $("#viewType").val(type);
        $("#viewEngine").val(engine);
        $("#viewMeter").val(meter);
        $("#viewHeight").val(height);
        $("#viewManufacturer").val(manufacturer);
        $("#viewmYear").val(mYear);
        $("#viewDealer").val(dealer);
        $("#viewpYear").val(pYear);
        $("#viewOperator").val(operator);


    });

    //View Crane Details End






//Update Crane Start
    $(document).on('click', '#uCraneID', function () { //after clicking the button which id is uCraneID , call this function

        var craneId = $(this).data("id");

        var engine = $(this).data("engine");
        var meter = $(this).data("meter");
        var height = $(this).data("height");
        var manufacturer = $(this).data("manufacturer");
        var mYear = $(this).data("myear");
        var dealer = $(this).data("dealer");
        var pYear = $(this).data("pyear");
        var operator = $(this).data("operator");


        $("#hiddenCraneId").val(craneId);

        $("#updateEngine").val(engine);
        $("#updateMeter").val(meter);
        $("#updateHeight").val(height);
        $("#updateManufacturer").val(manufacturer);
        $("#updatemYear").val(mYear);
        $("#updateDealer").val(dealer);
        $("#updatepYear").val(pYear);
        $("#updateOperator").val(operator);

    });

    function updateCrane() {

        var hiddenCraneId=$("#hiddenCraneId").val();

        var engine=$("#updateEngine").val();
        var meter=$("#updateMeter").val();
        var height=$("#updateHeight").val();
        var manufacturer=$("#updateManufacturer").val();
        var mYear=$("#updatemYear").val();
        var dealer=$("#updateDealer").val();
        var pYear=$("#updatepYear").val();
        var operator=$("#updateOperator").val();


        $.post('updateCrane',{

            hiddenCraneId:hiddenCraneId,

            engine:engine,
            meter:meter,
            height:height,
            manufacturer:manufacturer,
            mYear:mYear,
            dealer:dealer,
            pYear:pYear,
            operator:operator

        },function (data) {


            if (data.errors != null) { //If there is validation errors

                if(data.errors.engine){
                    var p = document.getElementById('updateEngineError');
                    p.innerHTML = data.errors.engine[0];
                }

                if(data.errors.meter){
                    var p = document.getElementById('updateMeterError');
                    p.innerHTML = data.errors.meter[0];
                }

                if(data.errors.height){
                    var p = document.getElementById('updateHeightError');
                    p.innerHTML = data.errors.height[0];
                }

                if(data.errors.manufacturer){
                    var p = document.getElementById('updateManufacturerError');
                    p.innerHTML = data.errors.manufacturer[0];
                }

                if(data.errors.mYear){
                    var p = document.getElementById('updatemYearError');
                    p.innerHTML = data.errors.mYear[0];
                }

                if(data.errors.dealer){
                    var p = document.getElementById('updateDealerError');
                    p.innerHTML = data.errors.dealer[0];
                }

                if(data.errors.pYear){
                    var p = document.getElementById('updatepYearError');
                    p.innerHTML = data.errors.pYear[0];
                }

                if(data.errors.operator){
                    var p = document.getElementById('updateOperatorError');
                    p.innerHTML = data.errors.operator[0];
                }



            }



            if(data.success != null){
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'CRANE UPDATED',
                    autoHide: true, //true | false
                    delay: 1500, //number ms
                    position: {
                        x: "right",
                        y: "top"
                    },
                    icon: '<img src="{{ URL::asset('assets/images/correct.png')}}" />',
                    message: data.success,
                });

                setTimeout(function () {
                    location.reload();
                }, 1500);


            }
        })
    }
 //Update Crane End








//Delete Crane Start
    function deleteCrane(id) {

        $.post('deleteCrane', {

            id:id

        }, function (data) {

            if(data.success){
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'CRANE DELETED',
                    autoHide: true, //true | false
                    delay: 1500, //number ms
                    position: {
                        x: "right",
                        y: "top"
                    },
                    icon: '<img src="{{ URL::asset('assets/images/correct.png')}}" />',
                    message: data.success,
                });

                setTimeout(function () {
                    location.reload();
                }, 1500);


            }

        });
    }
    //Delete Crane End





    //Hide Validation errors after closing the modal without refreshing
    $('.modal').on('hidden.bs.modal', function () {

                        //Add Crane

                                $('#engineError').html('');
                                $('#meterError').html('');
                                $('#heightError').html('');
                                $('#manufacturerError').html('');
                                $('#mYearError').html('');
                                $('#dealerError').html('');
                                $('#pYearError').html('');
                                $('#operatorError').html('');


                        //Update Crane

                                $('#updateEngineError').html('');
                                $('#updateMeterError').html('');
                                $('#updateHeightError').html('');
                                $('#updateManufacturerError').html('');
                                $('#updatemYearError').html('');
                                $('#updateDealerError').html('');
                                $('#updatepYearError').html('');
                                $('#updateOperatorError').html('');


                $('input').val(''); //Clear input values of input fields

    });





</script>

@include('includes/footer_end')