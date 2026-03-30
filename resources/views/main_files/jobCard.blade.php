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
                                    data-toggle="modal"  data-target="#addJobModal" >
                                Create Job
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
                                        <th>JOB NO</th>
                                        <th>CUSTOMER</th>
                                        <th>QUOTATION</th>
                                        <th>PRODUCT</th>
                                        <th>STATUS</th>
                                        <th>JOB</th>
                                        
                                    </tr>
                                </thead>

                                <tbody>

                                @if(isset($jobs))
                                    @if(count($jobs)>0)
                                        @foreach($jobs as $job)

                                            <tr>
                                                <td>JOB-{{$job->idjob_card}}</td>

                                                <td>{{$job->customer->company_name}}</td>

                                                <td>QTA-{{$job->quotation->idquotation}}</td>

                                               



                                    <!--Product Start-->
                                                <td>

                                                    <p>


                                                        @foreach($job->product as $product)
                                                            <button type="button"
                                                                    class="btn btn-sm btn-default  waves-effect waves-light"
                                                                    data-toggle="modal"

                                                                    data-crane="{{ $product->managecrane->crane->category }} - {{ $product->managecrane->crane->type }}"
                                                                    data-location="{{ $product->location }}"
                                                                    data-operator="{{ $product->operator }}"
                                                                    data-helper="{{ $product->helper }}"
                                                                    data-expectedstart="{{ $product->expected_start }}"
                                                                    data-expectedend="{{ $product->expected_end }}"
                                                                    data-dispatchdate="{{ $product->dispatch_date }}"
                                                                    data-returndate="{{ $product->return_date }}"
                                                                    data-hours="{{ $product->total_hours }}"
                                                                    data-description="{{ $product->description }}"

                                                                    id="viewProductID"
                                                                    data-target="#viewProductModal">
                                                                <i class="fa fa-eye"></i>
                                                            </button>
                                                        @endforeach

                                                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                                                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==3)

                                                        @foreach($job->product as $product)
                                                            <button type="button"
                                                                    class="btn btn-sm btn-warning  waves-effect waves-light"
                                                                    data-toggle="modal"

                                                                    data-id="{{ $product->idproduct }}"

                                                                    data-crane="{{ $product->managecrane->idcrane_management }}"
                                                                    data-location="{{ $product->location }}"
                                                                    data-operator="{{ $product->operator }}"
                                                                    data-helper="{{ $product->helper }}"
                                                                    data-expectedstart="{{ $product->expected_start }}"
                                                                    data-expectedend="{{ $product->expected_end }}"
                                                                    data-dispatchdate="{{ $product->dispatch_date }}"
                                                                    data-returndate="{{ $product->return_date }}"
                                                                    data-hours="{{ $product->total_hours }}"
                                                                    data-productdescription="{{ $product->description }}"

                                                                    id="uProductID"
                                                                    data-target="#updateProductModal">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
 
                                                        @endforeach
                                                    
                                                    @endif

                                                    </p>

                                                </td>
                                    <!--Product End-->



                                    <!--Status Start-->

                                                @if($job->status==0)
                                                    <td>
                                                        <span>PENDING</span>

                                                    </td>
                                                @endif

                                                @if($job->status==1)
                                                    <td>
                                                        <span>COMPLETED</span>

                                                    </td>
                                                @endif

                                    <!--Status End-->



                                    <!--Job Start-->
                                                <td>

                                                    <p>

                                                    @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                                                        \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==2)
                                                        
                                                        <button type="button"
                                                                class="btn btn-sm btn-warning  waves-effect waves-light"
                                                                data-toggle="modal"

                                                                data-id="{{ $job->idjob_card }}"
                                                                data-date="{{ $job->job_date }}"
                                                                data-customer="{{ $job->customer->idcustomer }}"
                                                                data-quotation="{{ $job->quotation_idquotation }}"
                                                                data-jobdescription="{{ $job->description }}"
                                                                data-salesperson="{{ $job->sales_person }}"

                                                                id="uJobID"
                                                                data-target="#updateJobModal">
                                                            <i class="fa fa-edit"></i>
                                                        </button>

                                                    @endif


                                                @if(\Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==1 ||
                                                    \Illuminate\Support\Facades\Auth::user()->user_role_iduser_role==3)

                                                    @foreach($job->product as $product)
                                                        <button type="button"
                                                                class="btn btn-sm btn-primary  waves-effect waves-light"
                                                                data-toggle="modal"

                                                                data-id="{{ $job->idjob_card }}"

                                                                data-qty="{{ $product->total_hours }}"
                                                                data-rate="{{ $job->quotation->min_rate }}"
                                                                data-mobilization="{{ $job->quotation->mobilization }}"
                                                                data-date="{{ $job->job_date }}"
                                                                data-crane="{{ $product->crane_management_idcrane_management }}"
                                                                data-cranecategory="{{ $product->managecrane->crane->category }}"
                                                                data-cranetype="{{ $product->managecrane->crane->type  }}"
                                                                data-customer="{{ $job->customer_idcustomer }}"

                                                                id="completeJobID"
                                                                data-target="#completeJobModal">
                                                            <i class="fa fa-check"></i>
                                                        </button>
                                                    @endforeach
                                                    
                                                @endif


                                                    </p>

                                                </td>
                                    <!--Job End-->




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








<!-- Add Job Modal Start-->
<div class="modal fade" id="addJobModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Create Job</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">


                <h6 class="modal-title mt-0">Job Information</h6>
                <hr>
                <div class="row">


                    <div class="col-3">
                        <div class="form-group">
                            <label>Date <span style="color:red">*</span> </label>
                            <input type="date" class="form-control" name="date"
                                id="date" required placeholder="Date" />
                            <span class="text-danger" id="dateError"></span>
                        </div>
                    </div>


                    <div class="col-4">
                        <div class="form-group">
                            <label>Customer <span style="color: red">*</span></label>
                            <select  onchange="loadQuotations(this.value)" class="form-control" name="customer_id" id="customer_id" required>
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


                    <div class="col-5">
                        <div class="form-group">
                            <label>Quotation <span style="color: red">*</span></label>
                            <select  onchange="showAmount(this.value)" class="form-control" name="quotation_id" id="quotation_id" required>
                                <option disabled value="" selected>Quotation</option>
                                @if(isset($quotations))
                                    @foreach($quotations as $quotation)
                                        <option value="{{$quotation->idquotation}}" > 
                                            {{$quotation->customer ? $quotation->customer->company_name : 'N/A' }}  |
                                            QTA - {{$quotation->idquotation}}   |    
                                            {{$quotation->crane ? $quotation->crane->category : 'N/A' }}-
                                            {{$quotation->crane ? $quotation->crane->type : 'N/A' }}</option>
                                    @endforeach
                                @endif

                            </select>

                            <small class="text-danger" id="quotationError"></small>

                        </div>
                    </div>
                
                </div>

                <div class="row">

                    <div class="col-8">
                        <div class="form-group">
                            <label>Description <span style="color:red">*</span> </label>
                            <input type="text" class="form-control" name="description"
                                id="description" required placeholder="description" />
                            <span class="text-danger" id="descriptionError"></span>
                        </div>
                    </div>

                
                </div>



                <div class="form-group">
                    <button type="button"  class="btn btn-primary float-right"
                            onclick="saveJob()" >
                        Save Job
                    </button>
                </div>

            </div>

        </div>

    </div>
</div>
<!-- Add Job Modal End-->






<!--View Product modal Start-->
<div class="modal fade" id="viewProductModal" tabindex="-1" role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Product Details</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">

                <div class="form-group">

                    
                    <div class="row">

                        <div class="col-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Crane Type</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewCrane" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Location</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewLocation" readonly>
                                </div>
                            </div>
                        </div>
                    
                    </div>

                    <hr>

                    <div class="row">

                        <div class="col">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Operator</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewOperator" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Helper</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewHelper" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row">

                        <div class="col-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Expected Start</label>
                                <div class="col-sm-8">
                                    <input type="date" class="form-control" id="viewExpectedStart" readonly>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Expected End</label>
                                <div class="col-sm-8">
                                    <input type="date" class="form-control" id="viewExpectedEnd" readonly>
                                </div>
                            </div>
                        </div>

                    </div>


                    <div class="row">

                        <div class="col-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Dispatch Date</label>
                                <div class="col-sm-8">
                                    <input type="date" class="form-control" id="viewDispatchDate" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Return Date</label>
                                <div class="col-sm-8">
                                    <input type="date" class="form-control" id="viewReturnDate" readonly>
                                </div>
                            </div>
                        </div>

                    </div>

                    <hr>

                    <div class="row">


                        <div class="col-6">

                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Total Hours</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="viewHours" readonly>
                                </div>
                            </div>
                        </div>


                    </div>

                    <div class="row">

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

<!--View Product modal End-->








<!-- Update Job Modal Start-->
<div class="modal fade" id="updateJobModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Update Job</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">




                <div class="row">   

                    <div class="col-6">
                        <div class="form-group">

                            <input type="hidden" id="hiddenJobId" name="hiddenJobId">

                            <label>Customer</label>
                            <select onchange="showAmount(this.value)" class="form-control" name="updateCustomer" id="updateCustomer" required>
                                @if(isset($customers))
                                    @foreach($customers as $customer)
                                        <option value="{{$customer->idcustomer}}" 
                                            @if(isset($job) && $job->customer_idcustomer == $customer->idcustomer) selected @endif> {{"$customer->company_name" }}</option>
                                    @endforeach
                                @endif

                            </select>

                            <small class="text-danger" id="updateCraneError"></small>

                        </div>

                    </div>




                    <div class="col-12">
                        <div class="form-group">

                            <label>Quotation</label>
                            <select onchange="showAmount(this.value)" class="form-control" name="updateQuotation" id="updateQuotation" required>
                                @if(isset($quotations))
                                    @foreach($quotations as $quotation)
                                        <option value="{{$quotation->idquotation}}" 
                                            @if(isset($job) && $job->quotation_idquotation == $quotation->idquotation) selected @endif> 
                                            {{$quotation->customer ? $quotation->customer->company_name : 'N/A' }}  |
                                            QTA - {{$quotation->idquotation}}   |    
                                            {{$quotation->crane ? $quotation->crane->category : 'N/A' }}-
                                            {{$quotation->crane ? $quotation->crane->type : 'N/A' }}</option>
                                    @endforeach
                                @endif

                            </select>

                            <small class="text-danger" id="updateCraneError"></small>

                        </div>
                    </div>

                </div>


                <div class="row">

                    <div class="col-8">
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" class="form-control" name="updateJobDescription"
                                id="updateJobDescription" required placeholder="job description" />
                            <span class="text-danger" id="updateJobDescriptionError"></span>
                        </div>
                    </div>

                
                </div>




                <div class="form-group">
                    <button type="button"  class="btn btn-primary float-right"
                            onclick="updateJob()" >
                        Update Job</button>
                </div>

            </div>

        </div>

    </div>
</div>
<!-- Update Job Modal End-->






<!-- Update Product Modal Start-->
<div class="modal fade" id="updateProductModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Update Product</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">


                <h6 class="modal-title mt-0">Product Information</h6>
                <hr>
                <div class="row">



                    <div class="col">
                        <div class="form-group">
                            <input type="hidden" id="hiddenProductId" name="hiddenProductId">

                            <label>Crane type <span style="color:red">*</span></label>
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
                            <label>Location <span style="color:red">*</span> </label>
                            <input type="text" class="form-control" name="updateLocation"
                                id="updateLocation" required placeholder="location"/>
                            <span class="text-danger" id="updateLocationError"></span>
                        </div>
                    </div>

                    <div class="col">
                        <div class="form-group">
                            <label>Operator <span style="color:red">*</span> </label>
                            <input type="text" class="form-control" name="updateOperator"
                                id="updateOperator" required placeholder="operator"/>
                            <span class="text-danger" id="updateOperatorError"></span>
                        </div>
                    </div>

                    <div class="col">
                        <div class="form-group">
                            <label>Helper <span style="color:red">*</span> </label>
                            <input type="text" class="form-control" name="updateHelper"
                                id="updateHelper" required placeholder="helper"/>
                            <span class="text-danger" id="updateHelperError"></span>
                        </div>
                    </div>


                </div>

                <hr>

                <div class="row">

                    <div class="col-4">
                        <div class="form-group">
                            <label>Expected start <span style="color:red">*</span> </label>
                            <input type="date" class="form-control" name="updateExpectedStart"
                                id="updateExpectedStart" required placeholder="expected start"/>
                            <span class="text-danger" id="updateExpectedStartError"></span>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label>Expected end <span style="color:red">*</span> </label>
                            <input type="date" class="form-control" name="updateExpectedEnd"
                                id="updateExpectedEnd" required placeholder="expected end"/>
                            <span class="text-danger" id="updateExpectedEndError"></span>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-4">
                        <div class="form-group">
                            <label>Dispatch date</label>
                            <input type="date" class="form-control" name="updateDispatchDate"
                                id="updateDispatchDate" required placeholder="dispatch date"/>
                            <span class="text-danger" id="updateDispatchDateError"></span>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label>Return date</label>
                            <input type="date" class="form-control" name="updateReturnDate"
                                id="updateReturnDate" required placeholder="return date"/>
                            <span class="text-danger" id="updateReturnDateError"></span>
                        </div>
                    </div>
                
                </div>

                <hr>

                <div class="row">

                    <div class="col-4">
                        <div class="form-group">
                            <label>Total Hours</label>
                            <input type="text" class="form-control" name="updateHours"
                                id="updateHours" required placeholder="total Hours"/>
                            <span class="text-danger" id="updateHoursError"></span>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col">
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" class="form-control" name="updateProductDescription"
                                id="updateProductDescription" required placeholder="product description"/>
                            <span class="text-danger" id="updateProductDescriptionError"></span>
                        </div>
                    </div>

                </div>


                <div class="form-group">
                    <button type="button"  class="btn btn-primary float-right"
                            onclick="updateProduct()" >
                        Save Product</button>
                </div>

            </div>

        </div>

    </div>
</div>
<!-- Update Product Modal End-->





<!-- Complete Job Modal Start-->
<div class="modal fade" id="completeJobModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" >

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0 ">Complete Job?</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="ab" style="height: 20px"></div>

                <input type="hidden" id="completeJobId">
                <input type="hidden" id="completeQty">
                <input type="hidden" id="completeRate">
                <input type="hidden" id="completeMobilization">
                <input type="hidden" id="completeDate">
                <input type="hidden" id="completeCrane">
                <input type="hidden" id="completeCategory">
                <input type="hidden" id="completeType">
                <input type="hidden" id="completeCustomer">


                <div class="form-group">
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-primary mr-2" onclick="completeJob()">
                            Complete
                        </button>

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            Cancel
                        </button>
                    </div>
                </div>

                <hr>

        </div>

    </div>
</div>
<!-- Complete Job Modal End-->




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

        // Job - Select today onwards
    const jobtoday = new Date().toISOString().split('T')[0];
    document.getElementById("date").setAttribute("min", jobtoday);

        // Product - Expected Start: select today onwards
    const productExpectToday = new Date().toISOString().split('T')[0];
    document.getElementById("updateExpectedStart").setAttribute("min", productExpectToday);

        // When Expected Start changes
    document.getElementById('updateExpectedStart').addEventListener('change', function () {
        const updateExpectedStart = this.value;

        // Expected End > Expected Start
        document.getElementById('updateExpectedEnd').setAttribute('min', updateExpectedStart);

        // Set Dispatch Date > Expected Start
        document.getElementById('updateDispatchDate').setAttribute('min', updateExpectedStart);
    });

        // When Dispatch Date changes
    document.getElementById('updateDispatchDate').addEventListener('change', function () {
        const updateDispatchDate = this.value;

        // Set Return Date > Dispatch Date
        document.getElementById('updateReturnDate').setAttribute('min', updateDispatchDate);
    });








    




//Save Job Start
    function saveJob() {

        var date=$("#date").val();
        var customer=$("#customer_id").val();
        var quotation=$("#quotation_id").val();
        var description=$("#description").val();



        $.post('saveJob', {

            date:date,
            customer:customer,
            quotation:quotation,
            description:description,



        },function (data) {

            if (data.errors != null) { //If there is validation errors

                if(data.errors.date){
                    var p = document.getElementById('dateError');
                    p.innerHTML = data.errors.date[0];
                }

                if(data.errors.customer){
                    var p = document.getElementById('customerError');
                    p.innerHTML = data.errors.customer[0];
                }

                if(data.errors.quotation){
                    var p = document.getElementById('quotationError');
                    p.innerHTML = data.errors.quotation[0];
                }

                if(data.errors.description){
                    var p = document.getElementById('descriptionError');
                    p.innerHTML = data.errors.description[0];
                }



            }


            if(data.success != null){ //if there is no errors
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'JOB SAVED',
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
    //Save Job End





    //View Product Details Start

    $(document).on('click', '#viewProductID', function () { //after clicking the button which id is viewProductID , call this function

        var crane = $(this).data("crane");
        var location = $(this).data("location");
        var operator = $(this).data("operator");
        var helper = $(this).data("helper");
        var expectedstart = $(this).data("expectedstart");
        var expectedend = $(this).data("expectedend");
        var dispatchdate = $(this).data("dispatchdate");
        var returndate = $(this).data("returndate");
        var hours = $(this).data("hours");
        var description = $(this).data("description");



        $("#viewCrane").val(crane);
        $("#viewLocation").val(location);
        $("#viewOperator").val(operator);
        $("#viewHelper").val(helper);
        $("#viewExpectedStart").val(expectedstart);
        $("#viewExpectedEnd").val(expectedend);
        $("#viewDispatchDate").val(dispatchdate);
        $("#viewReturnDate").val(returndate);
        $("#viewHours").val(hours);
        $("#viewDescription").val(description);


        
    });

    //View Product Details End





//Update Job Start
    $(document).on('click', '#uJobID', function () { //after clicking the button which id is uJobID , call this function

        var jobId = $(this).data("id");


        var customer = $(this).data("customer");
        var quotation = $(this).data("quotation");
        var jobDescription = $(this).data("jobdescription");




        $("#hiddenJobId").val(jobId);


        $("#updateCustomer").val(customer);
        $("#updateSalesPerson").val(salesPerson);
        $("#updateQuotation").val(quotation);
        $("#updateJobDescription").val(jobDescription);


    });

    function updateJob() {

        var hiddenJobId=$("#hiddenJobId").val();


        var customer=$("#updateCustomer").val();
        var quotation=$("#updateQuotation").val();
        var jobDescription=$("#updateJobDescription").val();



        $.post('updateJob',{

            hiddenJobId:hiddenJobId,


            customer:customer,
            quotation:quotation,
            jobDescription:jobDescription,


        },function (data) {


            if (data.errors != null) { //If there is validation errors

                if(data.errors.jobDescription){
                    var p = document.getElementById('updateJobDescriptionError');
                    p.innerHTML = data.errors.jobDescription[0];
                }

            }



            if(data.success != null){
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'JOB UPDATED',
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
 //Update Job End


 



 //Update Product Start
    $(document).on('click', '#uProductID', function () { //after clicking the button which id is uProductID , call this function

        var productId = $(this).data("id");

        var crane = $(this).data("crane");
        var location = $(this).data("location");
        var operator = $(this).data("operator");
        var helper = $(this).data("helper");
        var expectedStart = $(this).data("expectedstart");
        var expectedEnd = $(this).data("expectedend");
        var dispatchdate = $(this).data("dispatchdate");
        var returndate = $(this).data("returndate");
        var hours = $(this).data("hours");
        var productDescription = $(this).data("productdescription");


        $("#hiddenProductId").val(productId);

        $("#updateCrane").val(crane);
        $("#updateLocation").val(location);
        $("#updateOperator").val(operator);
        $("#updateHelper").val(helper);
        $("#updateExpectedStart").val(expectedStart);
        $("#updateExpectedEnd").val(expectedEnd);
        $("#updateDispatchDate").val(dispatchdate);
        $("#updateReturnDate").val(returndate);
        $("#updateHours").val(hours);
        $("#updateProductDescription").val(productDescription);

    });

    function updateProduct() {

        var hiddenProductId=$("#hiddenProductId").val();

        var crane=$("#updateCrane").val();
        var location=$("#updateLocation").val();
        var operator=$("#updateOperator").val();
        var helper=$("#updateHelper").val();
        var expectedStart=$("#updateExpectedStart").val();
        var expectedEnd=$("#updateExpectedEnd").val();
        var dispatchdate=$("#updateDispatchDate").val();
        var returndate=$("#updateReturnDate").val();
        var hours=$("#updateHours").val();
        var productDescription=$("#updateProductDescription").val();


        $.post('updateProduct',{

            hiddenProductId:hiddenProductId,

            crane:crane,
            location:location,
            operator:operator,
            helper:helper,
            expectedStart:expectedStart,
            expectedEnd:expectedEnd,
            dispatchdate:dispatchdate,
            returndate:returndate,
            hours:hours,
            productDescription:productDescription


        },function (data) {


            if (data.errors != null) { //If there is validation errors

                if(data.errors.crane){
                    var p = document.getElementById('updateCraneError');
                    p.innerHTML = data.errors.crane[0];
                }

                if(data.errors.location){
                    var p = document.getElementById('updateLocationError');
                    p.innerHTML = data.errors.location[0];
                }

                if(data.errors.operator){
                    var p = document.getElementById('updateOperatorError');
                    p.innerHTML = data.errors.operator[0];
                }

                if(data.errors.helper){
                    var p = document.getElementById('updateHelperError');
                    p.innerHTML = data.errors.helper[0];
                }

                if(data.errors.expectedStart){
                    var p = document.getElementById('updateExpectedStartError');
                    p.innerHTML = data.errors.expectedStart[0];
                }


                if(data.errors.expectedEnd){
                    var p = document.getElementById('updateExpectedEndError');
                    p.innerHTML = data.errors.expectedEnd[0];
                }


            }




            if(data.success != null){
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'PRODUCT UPDATED',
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
 //Update Product End







 // Complete Job Start
    $(document).on('click', '#completeJobID', function () {

        var id = $(this).data("id");
        var qty = $(this).data("qty");
        var rate = $(this).data("rate");
        var mobilization = $(this).data("mobilization");
        var date = $(this).data("date");
        var crane = $(this).data("crane");
        var cranecategory = $(this).data("cranecategory");
        var cranetype = $(this).data("cranetype");
        var customer = $(this).data("customer");

        // Set values into hidden fields inside the modal
        $("#completeJobId").val(id);
        $("#completeQty").val(qty);
        $("#completeRate").val(rate);
        $("#completeMobilization").val(mobilization);
        $("#completeDate").val(date);
        $("#completeCrane").val(crane);
        $("#completeCategory").val(cranecategory);
        $("#completeType").val(cranetype);
        $("#completeCustomer").val(customer);
    });


    function completeJob() {

        var id = $("#completeJobId").val();
        var qty = $("#completeQty").val();
        var rate = $("#completeRate").val();
        var mobilization = $("#completeMobilization").val();
        var date = $("#completeDate").val();
        var crane = $("#completeCrane").val();
        var cranecategory = $("#completeCategory").val();
        var cranetype = $("#completeType").val();
        var customer = $("#completeCustomer").val();


    $.post('completeJob', {

        
        id: id,
        qty: qty,
        rate: rate,
        mobilization: mobilization,
        date: date,
        crane: crane,
        cranecategory: cranecategory,
        cranetype: cranetype,
        customer: customer


    }, function (data) {

        if(data.success != null){
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'JOB COMPLETED',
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

 //Update Product End







    //Hide Validation errors after closing the modal without refreshing
    $('.modal').on('hidden.bs.modal', function () {

                        //Add Job
                                $('#dateError').html('');
                                $('#customerError').html('');
                                $('#quotationError').html('');
                                $('#descriptionError').html('');
                                $('#salesPersonError').html('');


                        //Update Job
                                $('#updateDescriptionError').html('');
                                $('#updateSalesPersonError').html('');


                        //Update Product
                                $('#updateCraneError').html('');
                                $('#updateLocationError').html('');
                                $('#updateOperatorError').html('');
                                $('#updateHelperError').html('');
                                $('#updateExpectedStartError').html('');
                                $('#updateExpectedEndError').html('');



                $('input').val(''); //Clear input values of input fields

    });





</script>

@include('includes/footer_end')