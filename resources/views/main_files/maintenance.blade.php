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

                    <div class="row">

                        <div class="col-lg-8">
                        </div>

                        <div class="col-lg-4">
                            <button type="button" class="btn btn-primary float-right"
                                    data-toggle="modal"  data-target="#addMaintenanceModal" >
                                Add Card
                            </button>
                        </div>

                    </div>



                <br/>




             <!--Data Table Start-->

                    <div class="table-rep-plugin">
                        <div class="table-responsive b-0" data-pattern="priority-columns">


                            <table id="datatable"   class="table table-striped table-bordered"
                                   cellspacing="0"
                                   width="100%">

                                <thead>
                                <tr>
                                    <th>CARD NO</th>
                                    <th>CRANE</th>
                                    <th>DESCRIPTION</th>
                                    <th>STATUS</th>
                                    <th>OPTIONS</th>
                                </tr>
                                </thead>

                                <tbody>

                                @if(isset($maintenances))
                                    @if(count($maintenances)>0)
                                        @foreach($maintenances as $maintenance)

                                            <tr>
                                                <td>CARD-{{$maintenance->idmaintenance}}</td>

                                                <td>{{$maintenance->managecrane->crane->category ?? 'N/A'}} - {{$maintenance->managecrane->crane->type ?? 'N/A'}}</td>

                                                <td>{{$maintenance->description}}</td>



                                                <!--Status Start-->
                                            
                                                @if($maintenance->status==0)
                                                    <td>
                                                        <span>PENDING</span>

                                                    </td>
                                                @endif

                                                @if($maintenance->status==1)
                                                    <td>
                                                        <span>COMPLETED</span>

                                                    </td>
                                                @endif

                                            <!--Status End-->


                                            

                                                <!--Options Start-->
                                                <td>

                                                    <p>

                                                        <button type="button" title="View"
                                                                class="btn btn-sm btn-default  waves-effect waves-light"
                                                                data-toggle="modal"

                                                                data-crane="{{ $maintenance->managecrane->crane->category}} - {{ $maintenance->managecrane->crane->type}}"
                                                                data-date="{{ $maintenance->date }}"
                                                                data-description="{{ $maintenance->description }}"
                                                                data-meter="{{ $maintenance->meter }}"
                                                                data-estimatedstart="{{ $maintenance->estimated_start }}"
                                                                data-estimatedend="{{ $maintenance->estimated_end }}"
                                                                

                                                                id="viewMaintainID"
                                                                data-target="#viewMaintainModal"><i 
                                                                    class="fa fa-eye"></i>
                                                        </button>

                                                        <button type="button"
                                                                class="btn btn-sm btn-warning  waves-effect waves-light"
                                                                data-toggle="modal"

                                                                data-id="{{ $maintenance->idmaintenance }}"

                                                                data-crane="{{ $maintenance->managecrane->idcrane_management}}"
                                                                {{-- data-date="{{ $maintenance->date }}" --}}
                                                                data-description="{{ $maintenance->description }}"
                                                                data-meter="{{ $maintenance->meter }}"
                                                                data-estimatedstart="{{ $maintenance->estimated_start }}"
                                                                data-estimatedend="{{ $maintenance->estimated_end }}"


                                                                id="uMaintainCardID"
                                                                data-target="#updateMaintainCardModal"><i 
                                                                    class="fa fa-edit"></i>
                                                        </button>

                                                        <button type="button"
                                                                class="btn btn-sm btn-primary  waves-effect waves-light"
                                                                onclick="completeCard({{ $maintenance->idmaintenance }})">
                                                            <i class="fa fa-check"></i>
                                                        </button>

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








<!-- Add Maintenance Modal Start-->
<div class="modal fade" id="addMaintenanceModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Add Card</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>
            

                <div class="modal-body">


                    <div class="row">

                        <div class="col">
                            <div class="form-group">
                                <label>Crane <span style="color:red">*</span></label>
                                <select onchange="showAmount(this.value)" class="form-control" name="crane_id" id="crane_id" required>
                                    <option disabled value="">Select Crane</option>
                                    @if(isset($managecranes))
                                        @foreach($managecranes as $managecrane)
                                            <option value="{{ $managecrane->idcrane_management}}">
                                                {{ $managecrane->crane->category}} - {{ $managecrane->crane->type}}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>

                                <small class="text-danger" id="craneError"></small>
                            </div>
                        </div>


                        <div class="col">
                            <div class="form-group">
                                <label>Date<span style="color:red">*</span> </label>
                                <input type="date" class="form-control" name="date"
                                    id="date" required placeholder="date" />
                                <span class="text-danger" id="dateError"></span>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group">
                                <label>Description <span style="color:red">*</span> </label>
                                <input type="text" class="form-control" name="description"
                                    id="description" required placeholder="description" />
                                <span class="text-danger" id="descriptionError"></span>
                            </div>
                        </div>

                    </div>


                    <div class="row">


                        <div class="col">
                            <div class="form-group">
                                <label>Meter Reading <span style="color:red">*</span> </label>
                                <input type="text" class="form-control" name="meter"
                                    id="meter" required placeholder="meter reading" />
                                <span class="text-danger" id="meterError"></span>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group">
                                <label>Estimated Start <span style="color:red">*</span> </label>
                                <input type="date" class="form-control" name="estimatedStart"
                                    id="estimatedStart" required placeholder="estimated start" />
                                <span class="text-danger" id="estimatedStartError"></span>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group">
                                <label>Estimated End <span style="color:red">*</span> </label>
                                <input type="date" class="form-control" name="estimatedEnd"
                                    id="estimatedEnd" required placeholder="estimated end" />
                                <span class="text-danger" id="estimatedEndError"></span>
                            </div>
                        </div>
                    
                    </div>


                    <div class="form-group">
                        <button type="button"  class="btn btn-primary float-right"
                                onclick="saveCard()" >
                          Save Card
                        </button>
                    </div>

                </div>

        </div>

    </div>
</div>
<!-- Add Maintenance Modal End-->







<!--View Maintenance modal Start-->
<div class="modal fade" id="viewMaintainModal" tabindex="-1" role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Card Details</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">

                <div class="form-group">

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Crane</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewCrane" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Date</label>
                        <div class="col-sm-8">
                            <input type="date" class="form-control" id="viewDate" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Description</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewDescription" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Meter Reading</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewMeter" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Estimated Start</label>
                        <div class="col-sm-8">
                            <input type="date" class="form-control" id="viewEstimatedStart" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Estimated End</label>
                        <div class="col-sm-8">
                            <input type="date" class="form-control" id="viewEstimatedEnd" readonly>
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

<!--View Maintenance modal End-->








<!-- Update Maintenance Modal Start-->
<div class="modal fade" id="updateMaintainCardModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Update Card</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">

                <div class="row">




                    <div class="col">
                        <div class="form-group">

                            <input type="hidden" id="hiddenCardId" name="hiddenCardId">

                            <label>Crane type </label>
                            <select onchange="showAmount(this.value)" class="form-control" name="updateCrane" id="updateCrane" required>
                                <option disabled value="">Select Crane</option>
                                @if(isset($managecranes))
                                    @foreach($managecranes as $managecrane)
                                        <option value="{{ $managecrane->idcrane_management}}">
                                            {{ $managecrane->crane->category}} - {{ $managecrane->crane->type}}
                                        </option>
                                    @endforeach
                                @endif
                            </select>

                            <small class="text-danger" id="updateCraneError"></small>
                        </div>
                    </div>


                    <div class="col">
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" class="form-control" name="updateDescription"
                                id="updateDescription" required placeholder="description"/>
                            <span class="text-danger" id="updateDescriptionError"></span>
                        </div>
                    </div>

                </div>


                <div class="row">

                    <div class="col"> 
                        <div class="form-group">
                            <label>Meter Reading</label>
                            <input type="text" class="form-control" name="updateMeter"
                                id="updateMeter" required placeholder="meter reading"/>
                            <span class="text-danger" id="updateMeterError"></span>
                        </div>
                    
                    </div>


                    <div class="col">
                        <div class="form-group">
                            <label>Estimated End</label>
                            <input type="date" class="form-control" name="updateEstimatedEnd"
                                id="updateEstimatedEnd" required placeholder="estimated end"/>
                            <span class="text-danger" id="updateEstimatedEndError"></span>
                        </div>
                    
                    </div>
                
                </div>



                <div class="form-group">
                    <button type="button"  class="btn btn-primary float-right"
                            onclick="updateMaintainCard()" >
                        Update Card</button>
                </div>

            </div>

        </div>

    </div>
</div>
<!-- Update Maintenance Modal End-->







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


        // current date - select today onwards
    const jobtoday = new Date().toISOString().split('T')[0];
    document.getElementById("date").setAttribute("min", jobtoday);

    
        // expected start date - select today onwards
    const jobexpect = new Date().toISOString().split('T')[0];
    document.getElementById("estimatedStart").setAttribute("min", jobexpect);

        // Add - estimated end validation
     document.getElementById('estimatedStart').addEventListener('change', function () {
        const estimatedStart = this.value;
        const estimatedEndInput = document.getElementById('estimatedEnd');

        // Set the minimum date of estimatedEnd to estimatedStart
        estimatedEndInput.min = estimatedStart;

        if (estimatedEndInput.value && estimatedEndInput.value < estimatedStart) {
            estimatedEndInput.value = '';
        }
    });

        // update - expected end date - select today onwards
    const expectEnd = new Date().toISOString().split('T')[0];
    document.getElementById("updateEstimatedEnd").setAttribute("min", expectEnd);







//Save Maintenance Start
    function saveCard() {

        var crane=$("#crane_id").val();
        var date=$("#date").val();
        var description=$("#description").val();
        var meter=$("#meter").val();
        var estimatedStart=$("#estimatedStart").val();
        var estimatedEnd=$("#estimatedEnd").val();


        $.post('saveCard', {

            crane:crane,
            date:date,
            description:description,
            meter:meter,
            estimatedStart:estimatedStart,
            estimatedEnd:estimatedEnd

        },function (data) {

            if (data.errors != null) { //If there is validation errors

                if(data.errors.crane){
                    var p = document.getElementById('craneError');
                    p.innerHTML = data.errors.crane[0];
                }

                if(data.errors.date){
                    var p = document.getElementById('dateError');
                    p.innerHTML = data.errors.date[0];
                }

                if(data.errors.description){
                    var p = document.getElementById('descriptionError');
                    p.innerHTML = data.errors.description[0];
                }

                if(data.errors.meter){
                    var p = document.getElementById('meterError');
                    p.innerHTML = data.errors.meter[0];
                }

                if(data.errors.estimatedStart){
                    var p = document.getElementById('estimatedStartError');
                    p.innerHTML = data.errors.estimatedStart[0];
                }

                if(data.errors.estimatedEnd){
                    var p = document.getElementById('estimatedEndError');
                    p.innerHTML = data.errors.estimatedEnd[0];
                }


            }


            if(data.success != null){ //if there is no errors
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'CARD SAVED',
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
    //Save Maintenance End






//View Maintenance Details Start

    $(document).on('click', '#viewMaintainID', function () { //after clicking the button which id is viewMaintainID , call this function

        var crane = $(this).data("crane");
        var date = $(this).data("date");
        var description = $(this).data("description");
        var meter = $(this).data("meter");
        var estimatedstart = $(this).data("estimatedstart");
        var estimatedend = $(this).data("estimatedend");

        $("#viewCrane").val(crane);
        $("#viewDate").val(date);
        $("#viewDescription").val(description);
        $("#viewMeter").val(meter);
        $("#viewEstimatedStart").val(estimatedstart);
        $("#viewEstimatedEnd").val(estimatedend);


    });

    //View Maintenance Details End





//Update Maintenance Start
    $(document).on('click', '#uMaintainCardID', function () { //after clicking the button which id is uMaintainCardID , call this function

        var cardId = $(this).data("id");

        
        var crane = $(this).data("crane");
        var description = $(this).data("description");
        var meter = $(this).data("meter");
        var estimatedEnd = $(this).data("estimatedend");
        



        $("#hiddenCardId").val(cardId);

        $("#updateCrane").val(crane);
        $("#updateDescription").val(description);
        $("#updateMeter").val(meter);
        $("#updateEstimatedEnd").val(estimatedEnd);

    });

    function updateMaintainCard() {

        var hiddenCardId=$("#hiddenCardId").val();

        var crane=$("#updateCrane").val();
        var description=$("#updateDescription").val();
        var meter=$("#updateMeter").val();
        var estimatedEnd=$("#updateEstimatedEnd").val();


        $.post('updateMaintainCard',{

            hiddenCardId:hiddenCardId,

            crane:crane,
            description:description,
            meter:meter,
            estimatedEnd:estimatedEnd


        },function (data) {


            if (data.errors != null) { //If there is validation errors

                if(data.errors.estimatedStart){
                    var p = document.getElementById('updateEstimatedStartError');
                    p.innerHTML = data.errors.estimatedStart[0];
                }

                if(data.errors.estimatedEnd){
                    var p = document.getElementById('updateEstimatedEndError');
                    p.innerHTML = data.errors.estimatedEnd[0];
                }

            }




            if(data.success != null){
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'CARD UPDATED',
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
 //Update Maintenance End






//Complete Maintenance Start

    function completeCard(id) {

        $.post('completeCard', {

            id:id

        }, function (data) {

            if(data.success){
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'MAINTENANCE COMPLETED',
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
    //Complete Maintenance End











    //Hide Validation errors after closing the modal without refreshing
    $('.modal').on('hidden.bs.modal', function () {

                        //Add Card
                                $('#craneError').html('');
                                $('#dateError').html('');
                                $('#descriptionError').html('');
                                $('#meterError').html('');
                                $('#estimatedStartError').html('');
                                $('#estimatedEndError').html('');


                        //Update Card
                                $('#updateEstimatedStartError').html('');
                                $('#updateEstimatedEndError').html('');


                $('input').val(''); //Clear input values of input fields

    });





</script>

@include('includes/footer_end')