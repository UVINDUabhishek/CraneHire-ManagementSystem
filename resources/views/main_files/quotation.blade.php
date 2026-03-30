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
                                    data-toggle="modal"  data-target="#addQuotationModal" >
                                Add Quotation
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
                                        <th>QUOTATION NO</th>
                                        <th>CUSTOMER</th>
                                        <th>CRANE TYPE</th>
                                        <th>DATE</th>
                                        <th>STATUS</th>
                                        <th>OPTIONS</th>
                                    </tr>
                                </thead>

                                <tbody>

                                @if(isset($quotations))
                                    @if(count($quotations)>0)
                                        @foreach($quotations as $quotation)

                                            <tr>
                                                <td>QTA-{{$quotation->idquotation}}</td>

                                                <td>{{$quotation->customer->company_name}}</td>

                                                <td>{{$quotation->crane->category}} - {{$quotation->crane->type}}</td>

                                                <td>{{$quotation->valid_from}}</td>

                                                


                                    <!--Status Start-->
                                                @if($quotation->status == 1)
                                                    <td>
                                                        <p>
                                                            <input type="checkbox"
                                                                   onchange="adMethod('{{ $quotation->idquotation}}','quotation')"
                                                                   id="{{"c".$quotation->idquotation}}" checked
                                                                   switch="none"/>
                                                            <label for="{{"c".$quotation->idquotation}}"
                                                                   data-on-label="On"
                                                                   data-off-label="Off"></label>
                                                        </p>
                                                    </td>


                                                @else
                                                    <td>
                                                        <p>
                                                            <input type="checkbox"
                                                                   onchange="adMethod('{{ $quotation->idquotation}}','quotation')"
                                                                   id="{{"c".$quotation->idquotation}}"
                                                                   switch="none"/>
                                                            <label for="{{"c".$quotation->idquotation}}"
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

                                                                data-customer="{{ $quotation->customer->company_name }}"
                                                                data-vfrom="{{ $quotation->valid_from }}"
                                                                data-vto="{{ $quotation->valid_to }}"
                                                                data-crane="{{ $quotation->crane->category }} - {{ $quotation->crane->type }}"
                                                                data-minhours="{{ $quotation->min_hours }}"
                                                                data-minrate="Rs {{ $quotation->min_rate }}"
                                                                data-maxhours="{{ $quotation->max_hours }}"
                                                                data-maxrate="Rs {{ $quotation->max_rate }}"
                                                                data-mobilization="Rs {{ $quotation->mobilization }}"
                                                                data-description="{{ $quotation->description }}"

                                                                id="viewQuotationID"
                                                                data-target="#viewQuotationModal">
                                                            <i class="fa fa-eye"></i>
                                                        </button>

                                                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                                                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==2)

                                                        <button type="button"
                                                                class="btn btn-sm btn-warning  waves-effect waves-light"
                                                                data-toggle="modal"

                                                                data-id="{{ $quotation->idquotation }}"
                                                                data-crane="{{ $quotation->crane->idcranes }}"
                                                                data-vto="{{ $quotation->valid_to }}"
                                                                data-minhours="{{ $quotation->min_hours }}"
                                                                data-minrate="{{ $quotation->min_rate }}"
                                                                data-maxhours="{{ $quotation->max_hours }}"
                                                                data-maxrate="{{ $quotation->max_rate }}"
                                                                data-mobilization="{{ $quotation->mobilization }}"
                                                                data-description="{{ $quotation->description }}"

                                                                id="uQuotationID"
                                                                data-target="#updateQuotationModal"><i
                                                                    class="fa fa-edit"></i>
                                                        </button>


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








<!-- Add Quotation Modal Start-->
<div class="modal fade" id="addQuotationModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Quotation</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

                <div class="modal-body">


                    <h6 class="modal-title mt-0">Product</h6>
                    <hr>
                    <div class="row">



                        <div class="col-4">
                            <div class="form-group">
                                <label>Customer <span style="color: red">*</span></label>
                                <select  onchange="showAmount(this.value)" class="form-control" name="customer_id" id="customer_id" required>
                                    <option disabled value="" selected>Customer</option>
                                    @if(isset($customers))
                                        @foreach($customers as $customer)
                                            <option value="{{$customer->idcustomer}}" > {{"$customer->company_name"}} </option>
                                        @endforeach
                                    @endif

                                </select>

                                <small class="text-danger" id="customerError"></small>

                            </div>
                        </div>


                        <div class="col">
                            <div class="form-group">
                                <label>Valid From <span style="color:red">*</span> </label>
                                <input type="date" class="form-control" name="validfrom"
                                    id="validFrom" required placeholder="Valid From" />
                                <span class="text-danger" id="vFromError"></span>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group">
                                <label>Valid To <span style="color:red">*</span> </label>
                                <input type="date" class="form-control" name="validto"
                                    id="validTo" required placeholder="Valid To" />
                                <span class="text-danger" id="vToError"></span>
                            </div>
                        </div>


                        <div class="col-4">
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
                        </div>


                    </div>
                    


                    <br>
                    <h6 class="modal-title mt-0">Rates</h6>
                    <hr>
                    <div class="row">

                        
                        <div class="col">
                            <div class="form-group">
                                <label>Minimum hours (day)<span style="color: red">*</span></label>
                                <input type="text" class="form-control" id="minHour"
                                        name="minHour" placeholder="min hours">
                                <small class="text-danger" id="minHourError"></small>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group">
                                <label>Minimum rate (hour)<span style="color: red">*</span></label>
                                <input type="text" class="form-control" id="minRate"
                                        name="minRate" placeholder="min rate">
                                <small class="text-danger" id="minRateError"></small>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col">
                            <div class="form-group">
                                <label>Maximum hours (day)<span style="color: red">*</span></label>
                                <input type="text" class="form-control" id="maxHour"
                                        name="maxHour" placeholder="max hours">
                                <small class="text-danger" id="maxHourError"></small>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group">
                                <label>Maximum rate (hour)<span style="color: red">*</span></label>
                                <input type="text" class="form-control" id="maxRate"
                                        name="maxRate" placeholder="max rate">
                                <small class="text-danger" id="maxRateError"></small>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col">
                            <div class="form-group">
                                <label>Mobilization<span style="color: red">*</span></label>
                                <input type="text" class="form-control" id="mobilization"
                                        name="mobilization" placeholder="mobilization">
                                <small class="text-danger" id="mobilizationError"></small>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group">
                                <label>Description<span style="color: red">*</span></label>
                                <input type="text" class="form-control" id="description"
                                        name="description" placeholder="description">
                                <small class="text-danger" id="descriptionError"></small>
                            </div>
                        </div>

                    </div>
                    


                    <div class="form-group">
                        <button type="button"  class="btn btn-primary float-right"
                            onclick="saveQuotation()" >Save Quotation
                        </button>
                    </div>

                    


                </div>

        </div>

    </div>
</div>
<!-- Add Quotation Modal End-->








<!--View Quotation modal Start-->
<div class="modal fade" id="viewQuotationModal" tabindex="-1" role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Quotation Details</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">

                <div class="form-group">

                    
                    <div class="row">

                        <div class="col-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Customer</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewCustomer" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Crane Type</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewCrane" readonly>
                                </div>
                            </div>
                        </div>
                    
                    </div>

                    <hr>

                    <div class="row">

                        <div class="col">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Valid From</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewVfrom" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Valid To</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewVto" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row">

                        <div class="col-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Minimum Hours</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewMinHours" readonly>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Minimum Rate</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewMinRate" readonly>
                                </div>
                            </div>
                        </div>

                    </div>


                    <div class="row">

                        <div class="col-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Maximum Hours</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewMaxHours" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Maximum Rate</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewMaxRate" readonly>
                                </div>
                            </div>
                        </div>

                    </div>

                    <hr>

                    <div class="row">

                        <div class="col-6">

                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Mobilization</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewMobilization" readonly>
                                </div>
                            </div>
                        </div>


                        <div class="col-6">

                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Description</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewDescription" readonly>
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

<!--View Quotation modal End-->








<!-- Update Quotation Modal Start-->
<div class="modal fade" id="updateQuotationModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Update Quotation</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">


                <div class="row">

                    <div class="col-6">
                        <div class="form-group">

                            <input type="hidden" id="hiddenQuotationId" name="hiddenQuotationId">


                            <label>Crane type</label>
                            <select onchange="showAmount(this.value)" class="form-control" name="updateCrane" id="updateCrane" required>
                                @if(isset($cranes))
                                    @foreach($cranes as $crane)
                                        <option value="{{$crane->idcranes}}" 
                                            @if(isset($quotation) && $quotation->cranes_idcranes == $crane->idcranes) selected @endif> {{"$crane->category" }} - {{"$crane->type" }}</option>
                                    @endforeach
                                @endif

                            </select>

                            <small class="text-danger" id="updateCraneError"></small>

                        </div>

                    </div>
                    
                    <div class="col-6">
                        <div class="form-group">
                            <label>Valid to</label>
                            <input type="date" class="form-control" name="updateValidTo"
                                id="updateValidTo" required placeholder="Valid To"/>
                            <span class="text-danger" id="updateValidToError"></span>
                        </div>
                    </div>
                
                </div>
                
                <div class="row">

                    <div class="col-6">
                        <div class="form-group">
                            <label>Minimum hours</label>
                            <input type="number" class="form-control" name="updateMinHours"
                                id="updateMinHours" required placeholder="minimum hours"/>
                            <span class="text-danger" id="updateMinHoursError"></span>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label>Minimum rate</label>
                            <input type="number" class="form-control" name="updateMinRate"
                                id="updateMinRate" required placeholder="minimum rate"/>
                            <span class="text-danger" id="updateMinRateError"></span>
                        </div>
                    </div>
                
                </div>
                
                <div class="row">

                    <div class="col-6">
                        <div class="form-group">
                            <label>Maximum hours</label>
                            <input type="number" class="form-control" name="updateMaxHours"
                                id="updateMaxHours" required placeholder="maximum hours"/>
                            <span class="text-danger" id="updateMaxHoursError"></span>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label>Maximum rate</label>
                            <input type="number" class="form-control" name="updateMaxRate"
                                id="updateMaxRate" required placeholder="maximum rate"/>
                            <span class="text-danger" id="updateMaxRateError"></span>
                        </div>
                    </div>
                
                </div>
                
                <div class="row">

                    <div class="col-6">
                        <div class="form-group">
                            <label>Mobilization</label>
                            <input type="number" class="form-control" name="updateMobilization"
                                id="updateMobilization" required placeholder="mobilization"/>
                            <span class="text-danger" id="updateMobilizationError"></span>
                        </div>
                    </div>

                    
                    <div class="col-6">
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" class="form-control" name="updateDescription"
                                id="updateDescription" required placeholder="description"/>
                            <span class="text-danger" id="updateDescriptionError"></span>
                        </div>
                    </div>
                
                </div>



                <div class="form-group">
                    <button type="button"  class="btn btn-primary float-right"
                            onclick="updateQuotation()" >
                        Update Quotation</button>
                </div>

            </div>

        </div>

    </div>
</div>
<!-- Update Quotation Modal End-->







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


    

    // select today onwards & valid from date onwards
    $(document).on("wheel", "input[type=number]", function (e) {
        $(this).blur();
    });

    // Add - select today onwards
    const today = new Date().toISOString().split('T')[0];
    document.getElementById("validFrom").setAttribute("min", today);

    // Update - select today onwards
    const updatetoday = new Date().toISOString().split('T')[0];
    document.getElementById("updateValidTo").setAttribute("min", updatetoday);

    document.getElementById('validFrom').addEventListener('change', function () {
        const validFrom = this.value;
        const validToInput = document.getElementById('validTo');
        validToInput.min = validFrom;
    });


    
    



    //Change Status
    function adMethod(dataID, tableName) {

        $.post('activateDeactivate', {id: dataID, table: tableName}, function (data) {

        });
    }









//Save Quotation Start
    function saveQuotation() {

        var customer=$("#customer_id").val();
        var validFrom=$("#validFrom").val();
        var validTo=$("#validTo").val();
        var crane_id=$("#crane_id").val();
        var minHrs=$("#minHour").val();
        var minRate=$("#minRate").val();
        var maxHrs=$("#maxHour").val();
        var maxRate=$("#maxRate").val();
        var mobilization=$("#mobilization").val();
        var description=$("#description").val();


        $.post('saveQuotation', {

            customer:customer,
            validFrom:validFrom,
            validTo:validTo,
            crane_id:crane_id,
            minHrs:minHrs,
            minRate:minRate,
            maxHrs:maxHrs,
            maxRate:maxRate,
            mobilization:mobilization,
            description:description


        },function (data) {

            if (data.errors != null) { //If there is validation errors

                if(data.errors.customer){
                    var p = document.getElementById('customerError');
                    p.innerHTML = data.errors.customer[0];
                }

                if(data.errors.validFrom){
                    var p = document.getElementById('vFromError');
                    p.innerHTML = data.errors.validFrom[0];
                }

                if(data.errors.validTo){
                    var p = document.getElementById('vToError');
                    p.innerHTML = data.errors.validTo[0];
                }

                if(data.errors.crane_id){
                    var p = document.getElementById('craneError');
                    p.innerHTML = data.errors.crane_id[0];
                }

                if(data.errors.minHrs){
                    var p = document.getElementById('minHourError');
                    p.innerHTML = data.errors.minHrs[0];
                }

                if(data.errors.minRate){
                    var p = document.getElementById('minRateError');
                    p.innerHTML = data.errors.minRate[0];
                }

                if(data.errors.maxHrs){
                    var p = document.getElementById('maxHourError');
                    p.innerHTML = data.errors.maxHrs[0];
                }

                if(data.errors.maxRate){
                    var p = document.getElementById('maxRateError');
                    p.innerHTML = data.errors.maxRate[0];
                }

                if(data.errors.mobilization){
                    var p = document.getElementById('mobilizationError');
                    p.innerHTML = data.errors.mobilization[0];
                }

                if(data.errors.description){
                    var p = document.getElementById('descriptionError');
                    p.innerHTML = data.errors.description[0];
                }
            }


            if(data.success != null){ //if there is no errors
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'Quotation SAVED',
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
    //Save Quotation End






//View Quotation Details Start

    $(document).on('click', '#viewQuotationID', function () { //after clicking the button which id is viewQuotationID , call this function

        var customer = $(this).data("customer");
        var validFrom = $(this).data("vfrom");
        var validTo = $(this).data("vto");
        var crane = $(this).data("crane");
        var minHours = $(this).data("minhours");
        var minRate = $(this).data("minrate");
        var maxHours = $(this).data("maxhours");
        var MaxRate = $(this).data("maxrate");
        var mobilization = $(this).data("mobilization");
        var description = $(this).data("description");



        $("#viewCustomer").val(customer);
        $("#viewVfrom").val(validFrom);
        $("#viewVto").val(validTo);
        $("#viewCrane").val(crane);
        $("#viewMinHours").val(minHours);
        $("#viewMinRate").val(minRate);
        $("#viewMaxHours").val(maxHours);
        $("#viewMaxRate").val(MaxRate);
        $("#viewMobilization").val(mobilization);
        $("#viewDescription").val(description);


        

    });

    //View Quotation Details End










//Update Quotation Start
    $(document).on('click', '#uQuotationID', function () { //after clicking the button which id is uQuotationID , call this function

        var quotationId = $(this).data("id");

        var crane = $(this).data("crane");
        var vTo = $(this).data("vto");
        var minHours = $(this).data("minhours");
        var minRate = $(this).data("minrate");
        var maxHours = $(this).data("maxhours");
        var maxRate = $(this).data("maxrate");
        var mobilization = $(this).data("mobilization");
        var description = $(this).data("description");
        


        $("#hiddenQuotationId").val(quotationId);

        $("#updateCrane").val(crane);
        $("#updateValidTo").val(vTo);
        $("#updateMinHours").val(minHours);
        $("#updateMinRate").val(minRate);
        $("#updateMaxHours").val(maxHours);
        $("#updateMaxRate").val(maxRate);
        $("#updateMobilization").val(mobilization);
        $("#updateDescription").val(description);


    });

    function updateQuotation() {

        var hiddenQuotationId=$("#hiddenQuotationId").val();

        var crane=$("#updateCrane").val();
        var vTo=$("#updateValidTo").val();
        var minHours=$("#updateMinHours").val();
        var minRate=$("#updateMinRate").val();
        var maxHours=$("#updateMaxHours").val();
        var maxRate=$("#updateMaxRate").val();
        var mobilization=$("#updateMobilization").val();
        var description=$("#updateDescription").val();


        $.post('updateQuotation',{

            hiddenQuotationId:hiddenQuotationId,

            crane:crane,
            vTo:vTo,
            minHours:minHours,
            minRate:minRate,
            maxHours:maxHours,
            maxRate:maxRate,
            mobilization:mobilization,
            description:description


        },function (data) {


            if (data.errors != null) { //If there is validation errors

                if(data.errors.crane){
                    var p = document.getElementById('updateCraneError');
                    p.innerHTML = data.errors.crane[0];
                }

                if(data.errors.vTo){
                    var p = document.getElementById('updateValidToError');
                    p.innerHTML = data.errors.vTo[0];
                }

                if(data.errors.minHours){
                    var p = document.getElementById('updateMinHoursError');
                    p.innerHTML = data.errors.minHours[0];
                }

                if(data.errors.minRate){
                    var p = document.getElementById('updateMinRateError');
                    p.innerHTML = data.errors.minRate[0];
                }

                if(data.errors.maxHours){
                    var p = document.getElementById('updateMaxHoursError');
                    p.innerHTML = data.errors.maxHours[0];
                }

                if(data.errors.maxRate){
                    var p = document.getElementById('updateMaxRateError');
                    p.innerHTML = data.errors.maxRate[0];
                }

                if(data.errors.mobilization){
                    var p = document.getElementById('updateMobilizationError');
                    p.innerHTML = data.errors.mobilization[0];
                }

                if(data.errors.description){
                    var p = document.getElementById('updateDescriptionError');
                    p.innerHTML = data.errors.description[0];
                }


            }



            if(data.success != null){
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'QUOTATION UPDATED',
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
 //Update Quotation End








    //Hide Validation errors after closing the modal without refreshing
    $('.modal').on('hidden.bs.modal', function () {

                        //Add Quotation
                                $('#customerError').html('');
                                $('#vFromError').html('');
                                $('#vToError').html('');
                                $('#craneError').html('');
                                $('#minHourError').html('');
                                $('#minRateError').html('');
                                $('#maxHourError').html('');
                                $('#maxRateError').html('');
                                $('#mobilizationError').html('');
                                $('#descriptionError').html('');


                        //Update Quotation
                                $('#updateCraneError').html('');
                                $('#updateValidToError').html('');
                                $('#updateMinHoursError').html('');
                                $('#updateMinRateError').html('');
                                $('#updateMaxHoursError').html('');
                                $('#updateMaxRateError').html('');
                                $('#updateMobilizationError').html('');
                                $('#updateDescriptionError').html('');


                $('input').val(''); //Clear input values of input fields

    });





</script>

@include('includes/footer_end')