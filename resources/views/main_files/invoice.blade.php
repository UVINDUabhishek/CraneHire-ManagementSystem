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

                    




             <!--Data Table Start-->

                    <div class="table-rep-plugin">
                        <div class="table-responsive b-0" data-pattern="priority-columns">


                            <table id="datatable"   class="table table-striped table-bordered"
                                   cellspacing="0"
                                   width="100%">

                                <thead>
                                    <tr>
                                        <th>JOB NO</th>
                                        <th>INVOICE NO</th>
                                        <th>CUSTOMER</th>
                                        <th>DESCRIPTION</th>
                                        <th>QTY</th>
                                        <th>RATE</th>
                                        <th>AMOUNT</th>
                                        <th>OPTIONS</th>
                                    </tr>
                                </thead>

                                <tbody>

                                @if(isset($invoices))
                                    @if(count($invoices)>0)
                                        @foreach($invoices as $invoice)

                                            <tr>
                                                <td>JOB-{{$invoice->job_card_idjob_card}}</td>

                                                <td>INV-{{$invoice->idinvoice}}</td>

                                                <td>{{$invoice->customer->company_name}}</td>

                                                <td>{{$invoice->description}}</td>

                                                <td>{{$invoice->qty}}</td>

                                                <td>{{$invoice->unit_rate}}</td>
                                                
                                                <td class="text-right">{{ number_format($invoice->qty * $invoice->unit_rate + $invoice->mobilization, 2)}}</td>



                                    <!--Options Start-->
                                                <td>

                                                    <p>

                                                        <button type="button" title="View"
                                                                class="btn btn-sm btn-default  waves-effect waves-light"
                                                                data-toggle="modal"

                                                                data-id="INV-{{ $invoice->idinvoice }}"
                                                                data-customerid="{{ $invoice->customer->company_name }}"
                                                                data-qty="{{ $invoice->qty }}"
                                                                data-rate="{{ $invoice->unit_rate }}"
                                                                data-mobilization="{{ $invoice->mobilization }}"
                                                                data-totalamount="{{ number_format($invoice->qty * $invoice->unit_rate + $invoice->mobilization, 2)}}"
                                                                data-description="{{ $invoice->description }}"
                                                                data-date="{{ $invoice->date }}"
                                                                

                                                                id="viewInvoiceID"
                                                                data-target="#viewInvoiceModal">
                                                            <i class="fa fa-eye"></i>
                                                        </button>

            
                                                        <button type="button"
                                                                class="btn btn-sm btn-warning  waves-effect waves-light"
                                                                data-toggle="modal"

                                                                data-id="{{ $invoice->idinvoice }}"

                                                                data-qty="{{ $invoice->qty }}"
                                                                data-rate="{{ $invoice->unit_rate }}"

                                                                data-description="{{ $invoice->description }}"
                                                                data-mobilization="{{ $invoice->mobilization }}"
                                                                data-status="{{ $invoice->status }}"
                                                                data-date="{{ $invoice->date }}"
                                                                data-jobid="{{ $invoice->job_card_idjob_card }}"
                                                                data-craneid="{{ $invoice->crane_management_idcrane_management }}"
                                                                data-customerid="{{ $invoice->customer_idcustomer }}"

                                                                id="uInvoiceID"
                                                                data-target="#updateInvoiceModal">
                                                            <i class="fa fa-edit"></i>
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









<!--View Invoice modal Start-->
<div class="modal fade" id="viewInvoiceModal" tabindex="-1" role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Invoice Details</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">

                <div class="form-group">

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Invoice No</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewInvoice" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Customer</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewCustomer" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Quantity</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewQuantity" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Unit Rate</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewcRate" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Mobilization</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewMobilization" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Total Amount</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewAmount" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Description</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewDescription" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Date</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewDate" readonly>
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

<!--View Invoice modal End-->
















<!-- Update Invoice Modal Start-->
<div class="modal fade" id="updateInvoiceModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Update Invoice</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">


                <div class="row">

                    <input type="hidden" id="hiddenInvoiceId" name="hiddenInvoiceId">

                    <input type="hidden" id="updateDescription">
                    <input type="hidden" id="updateMobilization">
                    <input type="hidden" id="updateStatus">
                    <input type="hidden" id="updateDate">
                    <input type="hidden" id="updateJobid">
                    <input type="hidden" id="updateCraneid">
                    <input type="hidden" id="updateCustomerid">


                    <div class="col">
                        <div class="form-group">
                            <label>Qty</label>

                            <input type="text" class="form-control" name="updateQty"
                                id="updateQty" required placeholder="qty"/>
                            <span class="text-danger" id="updateQtyError"></span>
                        </div>
                    </div>


                    <div class="col">
                        <div class="form-group">
                            <label>Rate</label>
                            <input type="text" class="form-control" name="updateRate"
                                id="updateRate" required placeholder="rate"/>
                            <span class="text-danger" id="updateRateError"></span>
                        </div>
                    </div>
                
                </div>



                <div class="form-group">
                    <button type="button"  class="btn btn-primary float-right"
                            onclick="updateInvoice()" >
                        Update</button>
                </div>

            </div>

        </div>

    </div>
</div>
<!-- Update Invoice Modal End-->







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






    //View Invoice Details Start

    $(document).on('click', '#viewInvoiceID', function () {


        var invid = $(this).data("id"); 
        var customerid = $(this).data("customerid");    //  .data("rnumber"); -> can't use uppercase letters
        var qty = $(this).data("qty");
        var rate = $(this).data("rate");
        var mobilization = $(this).data("mobilization");
        var amount = $(this).data("totalamount");
        var description = $(this).data("description");
        var date = $(this).data("date");


        $("#viewInvoice").val(invid);
        $("#viewCustomer").val(customerid);
        $("#viewQuantity").val(qty);
        $("#viewcRate").val(rate);
        $("#viewMobilization").val(mobilization);
        $("#viewAmount").val(amount);
        $("#viewDescription").val(description);
        $("#viewDate").val(date);


    });

    //View Invoice Details End













//Update Invoice Start
    $(document).on('click', '#uInvoiceID', function () { //after clicking the button which id is uInvoiceID , call this function


        var invoiceId = $(this).data("id");

        
        var qty = $(this).data("qty");
        var rate = $(this).data("rate");

        var description = $(this).data("description");
        var mobilization = $(this).data("mobilization");
        var status = $(this).data("status");
        var date = $(this).data("date");
        var jobid = $(this).data("jobid");
        var craneid = $(this).data("craneid");
        var customerid = $(this).data("customerid");



        $("#hiddenInvoiceId").val(invoiceId);

        $("#updateQty").val(qty);
        $("#updateRate").val(rate);

        $("#updateDescription").val(description);
        $("#updateMobilization").val(mobilization);
        $("#updateStatus").val(status);
        $("#updateDate").val(date);
        $("#updateJobid").val(jobid);
        $("#updateCraneid").val(craneid);
        $("#updateCustomerid").val(customerid);


    });

    function updateInvoice() {

        var hiddenInvoiceId=$("#hiddenInvoiceId").val();

        var qty=$("#updateQty").val();
        var rate=$("#updateRate").val();

        var description=$("#updateDescription").val();
        var mobilization=$("#updateMobilization").val();
        var status=$("#updateStatus").val();
        var date=$("#updateDate").val();
        var jobid=$("#updateJobid").val();
        var craneid=$("#updateCraneid").val();
        var customerid=$("#updateCustomerid").val();


        $.post('updateInvoice',{

            hiddenInvoiceId:hiddenInvoiceId,

            qty:qty,
            rate:rate,
            description:description,
            mobilization:mobilization,
            status:status,
            date:date,
            jobid:jobid,
            craneid:craneid,
            customerid:customerid



        },function (data) {


            if (data.errors != null) { //If there is validation errors

                if(data.errors.qty){
                    var p = document.getElementById('updateQtyError');
                    p.innerHTML = data.errors.qty[0];
                }

                if(data.errors.rate){
                    var p = document.getElementById('updateRateError');
                    p.innerHTML = data.errors.rate[0];
                }

            }



            if(data.success != null){
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'INVOICE UPDATED',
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
 //Update Invoice End








    //Hide Validation errors after closing the modal without refreshing
    $('.modal').on('hidden.bs.modal', function () {

                        //Update Invoice
                                $('#updateQtyError').html('');
                                $('#updateRateError').html('');


                $('input').val(''); //Clear input values of input fields

    });





</script>

@include('includes/footer_end')