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
                        <div class="col-lg-10">
                        </div>
                        <div class="col-lg-2 ">
                            <button type="button" class="btn btn-primary float-right"
                                    data-toggle="modal"  data-target="#addCustomerModal" >
                                Create Customer</button>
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
                                    <th>CUSTOMER ID</th>
                                    <th>COMPANY NAME</th>
                                    <th>CONTACT PERSON</th>
                                    <th>CONTACT NUMBER</th>
                                    <th>EMAIL</th>
                                    {{-- <th>STATUS</th> --}}
                                    <th>OPTIONS</th>
                                </tr>
                                </thead>

                                <tbody>

                                @if(isset($customers))
                                    @if(count($customers)>0)
                                        @foreach($customers as $customer)

                                            <tr>
                                                <td>REG-{{$customer->idcustomer}}</td>

                                                <td>{{$customer->company_name}}</td>

                                                <td>{{$customer->contact_person}}</td>

                                                <td>{{$customer->contact_no}}</td>

                                                <td>{{$customer->email}}</td>


                                                <!--Status Start-->
                                                {{-- @if($customer->status == 1)
                                                    <td>
                                                        <p>
                                                            <input type="checkbox"
                                                                   onchange="adMethod('{{ $customer->idcustomer}}','customer')"
                                                                   id="{{"c".$customer->idcustomer}}" checked
                                                                   switch="none"/>
                                                            <label for="{{"c".$customer->idcustomer}}"
                                                                   data-on-label="On"
                                                                   data-off-label="Off"></label>
                                                        </p>
                                                    </td>


                                                @else
                                                    <td>
                                                        <p>
                                                            <input type="checkbox"
                                                                   onchange="adMethod('{{ $customer->idcustomer}}','customer')"
                                                                   id="{{"c".$customer->idcustomer}}"
                                                                   switch="none"/>
                                                            <label for="{{"c".$customer->idcustomer}}"
                                                                   data-on-label="On"
                                                                   data-off-label="Off"></label>
                                                        </p>
                                                    </td>

                                            @endif --}}
                                            <!--Status End-->


                                                <!--Options Start-->
                                                <td>

                                                    <p>
                                                        <button type="button" title="View"
                                                                class="btn btn-sm btn-default  waves-effect waves-light"
                                                                data-toggle="modal"

                                                                {{-- data-rnumber -> can't use uppercase letters --}}

                                                                data-company="{{ $customer->company_name }}"     
                                                                data-rnumber="{{ $customer->registration_no }}"
                                                                data-vnumber="{{ $customer->vat_no }}"
                                                                data-caddress="{{ $customer->company_address }}"
                                                                data-baddress="{{ $customer->bill_address }}"
                                                                data-person="{{ $customer->contact_person }}"
                                                                data-contactno="{{ $customer->contact_no }}"
                                                                data-email="{{ $customer->email }}"

                                                                id="viewCustomerID"
                                                                data-target="#viewCustomerModal">
                                                            <i class="fa fa-eye"></i>
                                                        </button>

                                                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                                                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==2)

                                                        <button type="button"
                                                                class="btn btn-sm btn-warning  waves-effect waves-light"
                                                                data-toggle="modal"

                                                                data-id="{{ $customer->idcustomer }}"

                                                                data-company="{{ $customer->company_name }}"
                                                                data-rnumber="{{ $customer->registration_no }}"
                                                                data-vnumber="{{ $customer->vat_no }}"
                                                                data-caddress="{{ $customer->company_address }}"
                                                                data-baddress="{{ $customer->bill_address }}"
                                                                data-person="{{ $customer->contact_person }}"
                                                                data-contactno="{{ $customer->contact_no }}"
                                                                data-email="{{ $customer->email }}"

                                                                id="updateCustomerID"
                                                                data-target="#updateCustomerModal"><i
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





<!-- Add Customer Modal Start-->
<div class="modal fade" id="addCustomerModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Create Customer</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">
                    <div class="row">

                        <div class="col-lg-6">

                            <div class="form-group">
                                <label>Company Name<span style="color: red">*</span></label>
                                <input type="text" class="form-control" id="company"
                                    name="company" placeholder="Company Name">
                                <small class="text-danger" id="companyError"></small>
                            </div>

                            <div class="form-group">
                                <label>Registration Number <span style="color: red">*</span> </label>
                                <input type="text" class="form-control" id="rNumber"
                                    name="rNumber" placeholder="Registration Number">
                                <small class="text-danger" id="rNumberError"></small>
                            </div>

                            <div class="form-group">
                                <label>Vat Number <span style="color: red">*</span> </label>
                                <input type="text" class="form-control" id="vNumber"
                                    name="vNumber" placeholder="Vat Number">
                                <small class="text-danger" id="vNumberError"></small>
                            </div>

                            <div class="form-group">
                                <label>Company Address <span style="color: red">*</span> </label>
                                <input type="text" class="form-control" id="cAddress"
                                    name="cAddress" placeholder="Company Address">
                                <small class="text-danger" id="cAddressError"></small>
                            </div>
                        
                        </div>

                        <div class="col-lg-6">

                            <div class="form-group">
                                <label>Billing Address <span style="color: red">*</span> </label>
                                <input type="text" class="form-control" id="bAddress"
                                    name="bAddress" placeholder="Billing Address">
                                <small class="text-danger" id="bAddressError"></small>
                            </div>

                            <div class="form-group">
                                <label>Contact Person<span style="color: red">*</span></label>
                                <input type="text" class="form-control" id="person"
                                    name="person" placeholder="Contact Person">
                                <small class="text-danger" id="personError"></small>
                            </div>

                            <div class="form-group">
                                <label>Contact No<span style="color: red"> *</span></label>
                                <input type="number" class="form-control" id="contactNo"
                                    name="contactNo" placeholder="+(94) XX XXX XXXX">
                                <small class="text-danger" id="contactNoError"></small>
                            </div>

                            <div class="form-group">
                                <label>Email<span style="color: red">*</span></label>
                                <input type="email" class="form-control" id="email"
                                    name="email" placeholder="example@email.com">
                                <small class="text-danger" id="emailError"></small>
                            </div>

                            <div class="form-group">
                                <button type="button"  class="btn btn-primary float-right"
                                        onclick="saveCustomer()" > 
                                    Save Customer
                                </button>
                            </div>
                        
                        </div>

                    </div>

            </div>

        </div>

    </div>
</div>
<!-- Add Customer Modal End-->







<!--View Customer modal Start-->
<div class="modal fade" id="viewCustomerModal" tabindex="-1" role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Customer Details</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">

                <div class="form-group">

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Company Name</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewCompany" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Registration Number</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewrNumber" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Vat Number</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewvNumber" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Company Address</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewcAddress" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Billing Address</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewbAddress" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Contact Person</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewPerson" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Contact No</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewcontactNo" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Email</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewEmail" readonly>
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

<!--View Customer modal End-->







<!-- Update Customer Modal Start-->
<div class="modal fade" id="updateCustomerModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Update Customer</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">

                <div class="row">


                    <div class="col-6">
                        <div class="form-group">
                            <label>Company Name</label>


                            <input type="hidden" id="hiddenCustomerId" name="hiddenCustomerId">


                            <input type="text" class="form-control" name="updateCompany"
                                id="updateCompany" required placeholder="Company Name"/>
                            <span class="text-danger" id="updateCompanyError"></span>
                        </div>


                        <div class="form-group">
                            <label>Registration Number</label>
                            <input type="text" class="form-control" name="updaterNumber"
                                id="updaterNumber" required placeholder="Registration Number"/>
                            <span class="text-danger" id="updaterNumberError"></span>
                        </div>


                        <div class="form-group">
                            <label>Vat Number</label>
                            <input type="text" class="form-control" name="updatevNumber"
                                id="updatevNumber" required placeholder="Vat Number"/>
                            <span class="text-danger" id="updatevNumberError"></span>
                        </div>


                        <div class="form-group">
                            <label>Company Address</label>
                            <input type="text" class="form-control" name="updatecAddress"
                                id="updatecAddress" required placeholder="Company Address"/>
                            <span class="text-danger" id="updatecAddressError"></span>
                        </div>
                    
                    </div>

                    <div class="col-6">

                        <div class="form-group">
                            <label>Billing Address</label>
                            <input type="text" class="form-control" name="updatebAddress"
                                id="updatebAddress" required placeholder="Billing Address"/>
                            <span class="text-danger" id="updatebAddressError"></span>
                        </div>

                        <div class="form-group">
                            <label>Contact Person</label>
                            <input type="text" class="form-control" name="updatePerson"
                                id="updatePerson" required placeholder="Contact Person"/>
                            <span class="text-danger" id="updatePersonError"></span>
                        </div>

                        <div class="form-group">
                            <label>Contact No</label>
                            <input type="text" class="form-control" name="updatecontactNo"
                                id="updatecontactNo" required placeholder="Contact No"/>
                            <span class="text-danger" id="updatecontactNoError"></span>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="text" class="form-control" name="updateEmail"
                                id="updateEmail" required placeholder="Email"/>
                            <span class="text-danger" id="updateEmailError"></span>
                        </div>

                    </div>
                

                </div>

                <div class="form-group">
                    <button type="button"  class="btn btn-primary float-right"
                            onclick="updateCustomer()" >
                        Update Customer</button>
                </div>

            </div>

        </div>

    </div>
</div>
<!-- Update Customer Modal End-->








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
    function adMethod(dataID, tableName) {

        $.post('activateDeactivate', {id: dataID, table: tableName}, function (data) {


        });
    }



    //Save Customer Start
    function saveCustomer(){

        $("#companyError").html('');
        $("#rNumberError").html('');
        $("#vNumberError").html('');
        $("#cAddressError").html('');
        $("#bAddressError").html('');
        $("#personError").html('');
        $("#contactNoError").html('');
        $("#emailError").html('');



        var company = $("#company").val();
        var rNumber = $("#rNumber").val();
        var vNumber = $("#vNumber").val();
        var cAddress = $("#cAddress").val();
        var bAddress = $("#bAddress").val();
        var person = $("#person").val();
        var contactNo = $("#contactNo").val();
        var email = $("#email").val();


        $.post('saveCustomer',{

            company:company,
            rNumber:rNumber,
            vNumber:vNumber,
            cAddress:cAddress,
            bAddress:bAddress,
            person:person,
            contactNo:contactNo,
            email:email

        },function (data) {


            if (data.errors != null) {


                if(data.errors.company) {
                    var p = document.getElementById('companyError');
                    p.innerHTML = data.errors.company[0];
                }

                if(data.errors.rNumber) {
                    var p = document.getElementById('rNumberError');
                    p.innerHTML = data.errors.rNumber[0];
                }

                if(data.errors.vNumber) {
                    var p = document.getElementById('vNumberError');
                    p.innerHTML = data.errors.vNumber[0];
                }

                if(data.errors.cAddress) {
                    var p = document.getElementById('cAddressError');
                    p.innerHTML = data.errors.cAddress[0];
                }

                if(data.errors.bAddress) {
                    var p = document.getElementById('bAddressError');
                    p.innerHTML = data.errors.bAddress[0];
                }

                if(data.errors.person) {
                    var p = document.getElementById('personError');
                    p.innerHTML = data.errors.person[0];
                }

                if(data.errors.contactNo) {
                    var p = document.getElementById('contactNoError');
                    p.innerHTML = data.errors.contactNo[0];
                }

                if(data.errors.email) {
                    var p = document.getElementById('emailError');
                    p.innerHTML = data.errors.email[0];
                }


            }



            if (data.success != null) {
                notify({
                    type: "success",
                    title: 'CUSTOMER SAVED',
                    autoHide: true,
                    delay: 1500,
                    position: {
                        x: "right",
                        y: "top"
                    },
                    icon: '<img src="{{ URL::asset('assets/images/correct.png')}}" />',

                    message: data.success,
                });


                $('input').val('');
                setTimeout(function () {
                    $('#addCustomerModal').modal('hide');
                }, 200);
                location.reload();
            }


        });

    }
    //Save Customer End



    //View Customer Details Start

    $(document).on('click', '#viewCustomerID', function () {


        var company = $(this).data("company"); 
        var rNumber = $(this).data("rnumber");    //  .data("rnumber"); -> can't use uppercase letters
        var vNumber = $(this).data("vnumber");
        var cAddress = $(this).data("caddress");
        var bAddress = $(this).data("baddress");
        var person = $(this).data("person");
        var contactNo = $(this).data("contactno");
        var email = $(this).data("email");


        $("#viewCompany").val(company);
        $("#viewrNumber").val(rNumber);
        $("#viewvNumber").val(vNumber);
        $("#viewcAddress").val(cAddress);
        $("#viewbAddress").val(bAddress);
        $("#viewPerson").val(person);
        $("#viewcontactNo").val(contactNo);
        $("#viewEmail").val(email);


    });

    //View Customer Details End







    //Update Customer Start
    $(document).on('click', '#updateCustomerID', function () {

        var customerId = $(this).data("id");

        var company = $(this).data("company");
        var rNumber = $(this).data("rnumber");
        var vNumber = $(this).data("vnumber");
        var cAddress = $(this).data("caddress");
        var bAddress = $(this).data("baddress");
        var person = $(this).data("person");
        var contactNo = $(this).data("contactno");
        var email = $(this).data("email");



        $("#hiddenCustomerId").val(customerId);

        $("#updateCompany").val(company);
        $("#updaterNumber").val(rNumber);
        $("#updatevNumber").val(vNumber);
        $("#updatecAddress").val(cAddress);
        $("#updatebAddress").val(bAddress);
        $("#updatePerson").val(person);
        $("#updatecontactNo").val(contactNo);
        $("#updateEmail").val(email);

    });



    function updateCustomer() {


        var hiddenCustomerId=$("#hiddenCustomerId").val();

        var company = $("#updateCompany").val();
        var rNumber = $("#updaterNumber").val();
        var vNumber = $("#updatevNumber").val();
        var cAddress = $("#updatecAddress").val();
        var bAddress = $("#updatebAddress").val();
        var person = $("#updatePerson").val();
        var contactNo = $("#updatecontactNo").val();
        var email = $("#updateEmail").val();


        $.post('updateCustomer',{

            hiddenCustomerId:hiddenCustomerId,

            company:company,
            rNumber:rNumber,
            vNumber:vNumber,
            cAddress:cAddress,
            bAddress:bAddress,
            person:person,
            contactNo:contactNo,
            email:email


        }, function (data) {


            if (data.errors != null) {

                if(data.errors.company){
                    var p = document.getElementById('updateCompanyError');
                    p.innerHTML = data.errors.company[0];
                }

                if(data.errors.rNumber){
                    var p = document.getElementById('updaterNumberError');
                    p.innerHTML = data.errors.rNumber[0];
                }


                if(data.errors.vNumber){
                    var p = document.getElementById('updatevNumberError');
                    p.innerHTML = data.errors.vNumber[0];
                }


                if(data.errors.cAddress){
                    var p = document.getElementById('updatecAddressError');
                    p.innerHTML = data.errors.cAddress[0];
                }


                if(data.errors.bAddress){
                    var p = document.getElementById('updatebAddressError');
                    p.innerHTML = data.errors.bAddress[0];
                }

                if(data.errors.person){
                    var p = document.getElementById('updatePersonError');
                    p.innerHTML = data.errors.person[0];
                }


                if(data.errors.contactNo){
                    var p = document.getElementById('updatecontactNoError');
                    p.innerHTML = data.errors.contactNo[0];
                }


                if(data.errors.email){
                    var p = document.getElementById('updateEmailError');
                    p.innerHTML = data.errors.email[0];
                }


            }



            if(data.success != null){
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'CUSTOMER UPDATED',
                    autoHide: true, //true | false
                    delay: 2500, //number ms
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
    //Update Customer End





    //Hide Validation errors after closing the modal without refreshing
    $('.modal').on('hidden.bs.modal', function () {
        

                                $("#companyError").html('');
                                $("#rNumberError").html('');
                                $("#vNumberError").html('');
                                $("#cAddressError").html('');
                                $("#bAddressError").html('');
                                $("#personError").html('');
                                $("#contactNoError").html('');
                                $("#emailError").html('');



                                $('#updateCompanyError').html('');
                                $("#updaterNumberError").html('');
                                $("#updatevNumberError").html('');
                                $("#updatecAddressError").html('');
                                $("#updatebAddressError").html('');
                                $("#updatePersonError").html('');
                                $("#updatecontactNoError").html('');
                                $("#updateEmailError").html('');



                $('input').val(''); //Clear input values of input fields

    });



</script>
@include('includes/footer_end')