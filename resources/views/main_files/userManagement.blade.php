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
                        <div class="col-lg-10">
                        </div>
                        <div class="col-lg-2 ">
                            <button type="button" class="btn btn-primary float-right"
                                    data-toggle="modal"  data-target="#addUserModal" >
                                Create User</button>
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
                                    <th>USER ID</th>
                                    <th>USER ROLE</th>
                                    <th>NAME</th>
                                    <th>CONTACT NUMBER</th>
                                    <th>STATUS</th>
                                    <th>OPTIONS</th>
                                </tr>
                                </thead>

                                <tbody>

                                @if(isset($users))
                                    @if(count($users)>0)
                                        @foreach($users as $user)

                                            <tr>
                                                <td>REG-{{$user->idmaster_user}}</td>

                                                <td>{{$user->role}}</td>

                                                <td>{{$user->first_name}} {{$user->last_name}}</td>

                                                <td>{{$user->contact_no}}</td>


                                                <!--Status Start-->
                                                @if($user->status == 1)
                                                    <td>
                                                        <p>
                                                            <input type="checkbox"
                                                                   onchange="adMethod('{{ $user->idmaster_user}}','master_user')"
                                                                   id="{{"c".$user->idmaster_user}}" checked
                                                                   switch="none"/>
                                                            <label for="{{"c".$user->idmaster_user}}"
                                                                   data-on-label="On"
                                                                   data-off-label="Off"></label>
                                                        </p>
                                                    </td>


                                                @else
                                                    <td>
                                                        <p>
                                                            <input type="checkbox"
                                                                   onchange="adMethod('{{ $user->idmaster_user}}','master_user')"
                                                                   id="{{"c".$user->idmaster_user}}"
                                                                   switch="none"/>
                                                            <label for="{{"c".$user->idmaster_user}}"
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

                                                                data-firstname="{{ $user->first_name }}"
                                                                data-lastname="{{ $user->last_name }}"
                                                                data-contactNo="{{ $user->contact_no }}"
                                                                data-account="{{ $user->account }}"
                                                                data-role="{{ $user->role }}"

                                                                id="viewUserID"
                                                                data-target="#viewUserModal">
                                                            <i class="fa fa-eye"></i>
                                                        </button>

                                                        <button type="button"
                                                                class="btn btn-sm btn-warning  waves-effect waves-light"
                                                                data-toggle="modal"

                                                                data-id="{{ $user->idmaster_user }}"
                                                                data-firstname="{{ $user->first_name }}"
                                                                data-lastname="{{ $user->last_name }}"
                                                                data-contactNo="{{ $user->contact_no }}"
                                                                data-account="{{ $user->account }}"
                                                                data-role="{{ $user->role }}"

                                                                id="updateUserID"
                                                                data-target="#updateUserModal"><i
                                                                    class="fa fa-edit"></i>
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





<!-- Add User Modal Start-->
<div class="modal fade" id="addUserModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Create User</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">

                <div class="form-group">
                    <label>First Name<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="fName"
                           name="fName" placeholder="First Name">
                    <small class="text-danger" id="fNameError"></small>
                </div>

                <div class="form-group">
                    <label>Last Name <span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="lName"
                           name="lName" placeholder="Last Name">
                    <small class="text-danger" id="lNameError"></small>
                </div>

                <div class="form-group">
                    <label>Contact No<span style="color: red"> *</span></label>
                    <input type="number" class="form-control" id="contactNo"
                           name="contactNo" placeholder="+(94) XX XXX XXXX">
                    <small class="text-danger" id="contactNoError"></small>
                </div>

                <div class="form-group">
                    <label>Account<span style="color: red">*</span></label>
                    <input type="email" class="form-control" id="account"
                           name="account" placeholder="example@email.com">
                    <small class="text-danger" id="accountError"></small>
                </div>

                <div class="form-group">
                    <label>Password<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="password"
                           name="password" placeholder="Enter Password">
                    <small class="text-danger" id="passwordError"></small>
                </div>
                
                <div class="form-group">
                    <label>User Role <span style="color: red">*</span></label>
                    <select  onchange="showAmount(this.value)" class="form-control" name="role_id" id="role_id" required>
                        <option disabled value="" selected>User Role</option>
                        @if(isset($userRoles))
                            @foreach($userRoles as $role)
                                <option value="{{$role->iduser_role}}"  data-role-name="{{$role->role_name}}"> {{"$role->role_description" }} </option>
                            @endforeach
                        @endif

                    </select>

                    <small class="text-danger" id="roleError"></small>

                </div>

                <div class="form-group">
                    <button type="button"  class="btn btn-primary float-right"
                            onclick="saveUserByAdmin()" > 
                        Save User
                    </button>
                </div>

            </div>

        </div>

    </div>
</div>
<!-- Add User Modal End-->







<!--View User modal Start-->
<div class="modal fade" id="viewUserModal" tabindex="-1" role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">User Details</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">

                <div class="form-group">

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">First Name</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewFname" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Last Name</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewLname" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Contact Number</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewContactNo" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Account</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewAccount" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Role</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="viewRole" readonly>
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

<!--View User modal End-->







<!-- Update User Modal Start-->
<div class="modal fade" id="updateUserModal" tabindex="-1"
     role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mt-0">Update User</h5>
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">×
                </button>
            </div>

            <div class="modal-body">

                <div class="form-group">
                    <label>First Name</label>


                    <input type="hidden" id="hiddenUserId" name="hiddenUserId">


                    <input type="text" class="form-control" name="updateFname"
                           id="updateFname" required placeholder="First Name"/>
                    <span class="text-danger" id="updateFnameError"></span>
                </div>


                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" class="form-control" name="updateLname"
                           id="updateLname" required placeholder="Last Name"/>
                    <span class="text-danger" id="updateLnameError"></span>
                </div>


                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="number" class="form-control" name="updateContactNo"
                           id="updateContactNo" required placeholder="Contact Number"/>
                    <span class="text-danger" id="updateContactNoError"></span>
                </div>


                <div class="form-group">
                    <label>Account</label>
                    <input type="email" class="form-control" name="updateAccount"
                           id="updateAccount" required placeholder="Account"/>
                    <span class="text-danger" id="updateAccountError"></span>
                </div>

            
                <div class="form-group">
                    <label>User Role</label>
                    <select onchange="showAmount(this.value)" class="form-control" name="updateRole" id="updateRole" required>
                        @if(isset($userRoles))
                            @foreach($userRoles as $role)
                                <option value="{{$role->role_name}}"  data-role-id="{{$role->iduser_role}}" 
                                    @if(isset($user) && $user->role == $role->role_name) selected @endif> {{"$role->role_description" }} </option>
                            @endforeach
                        @endif

                    </select>

                    <small class="text-danger" id="updateRoleError"></small>

                </div>

                


                <div class="form-group">
                    <button type="button"  class="btn btn-primary float-right"
                            onclick="updateUser()" >
                        Update User</button>
                </div>

            </div>

        </div>

    </div>
</div>
<!-- Update User Modal End-->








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





    //Save User Start
    function saveUserByAdmin(){

        $("#fNameError").html('');
        $("#lNameError").html('');
        $("#contactNoError").html('');
        $("#accountError").html('');
        $("#passwordError").html('');
        $("#roleError").html('');



        var fName = $("#fName").val();
        var lName = $("#lName").val();
        var contactNo = $("#contactNo").val();
        var account = $("#account").val();
        var password = $("#password").val();
        var selectedRole = $("#role_id").val(); // role ID
        var selectedRoleText = $("#role_id option:selected").data("role-name"); // role description


        $.post('saveUserByAdmin',{

            fName:fName,
            lName:lName,
            contactNo:contactNo,
            account:account,
            password:password,
            roleId:selectedRole,
            role:selectedRoleText

        },function (data) {


            if (data.errors != null) {


                if(data.errors.fName) {
                    var p = document.getElementById('fNameError');
                    p.innerHTML = data.errors.fName[0];
                }

                if(data.errors.lName) {
                    var p = document.getElementById('lNameError');
                    p.innerHTML = data.errors.lName[0];
                }

                if(data.errors.contactNo) {
                    var p = document.getElementById('contactNoError');
                    p.innerHTML = data.errors.contactNo[0];
                }

                if(data.errors.account) {
                    var p = document.getElementById('accountError');
                    p.innerHTML = data.errors.account[0];
                }

                if(data.errors.password) {
                    var p = document.getElementById('passwordError');
                    p.innerHTML = data.errors.password[0];
                }

                if(data.errors.roleId) {
                    var p = document.getElementById('roleError');
                    p.innerHTML = data.errors.roleId[0];
                }


            }



            if (data.success != null) {
                notify({
                    type: "success",
                    title: 'USER SAVED',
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
                    $('#addUserModal').modal('hide');
                }, 200);
                location.reload();
            }


        });

    }
    //Save User End






    //View User Details Start

    $(document).on('click', '#viewUserID', function () {


        var firstName = $(this).data("firstname");
        var lastName = $(this).data("lastname");
        var contactNo = $(this).data("contactno");
        var account = $(this).data("account");
        var role = $(this).data("role");


        $("#viewFname").val(firstName);
        $("#viewLname").val(lastName);
        $("#viewContactNo").val(contactNo);
        $("#viewAccount").val(account);
        $("#viewRole").val(role);


    });

    //View User Details End







    //Update User Start
    $(document).on('click', '#updateUserID', function () {

        var userId = $(this).data("id");

        var firstName = $(this).data("firstname");
        var lastName = $(this).data("lastname");
        var contactNo = $(this).data("contactno");
        var account = $(this).data("account");
        var role = $(this).data("role");




        $("#hiddenUserId").val(userId);

        $("#updateFname").val(firstName);
        $("#updateLname").val(lastName);
        $("#updateContactNo").val(contactNo);
        $("#updateAccount").val(account);
        $("#updateRole").val(role);

    });



    function updateUser() {


        $('#updateFnameError').html('');
        $("#updateLnameError").html('');
        $("#updateContactNoError").html('');
        $("#updateAccountError").html('');
        $("#updateRoleError").html('');


        var hiddenUserId=$("#hiddenUserId").val();

        var firstName=$("#updateFname").val();
        var lastName=$("#updateLname").val();
        var contactNo=$("#updateContactNo").val();
        var account=$("#updateAccount").val();

        var roleName = $("#updateRole").val(); // role
        var roleId = $("#updateRole option:selected").data("role-id"); // id


        $.post('updateUser',{

            hiddenUserId:hiddenUserId,

            firstName:firstName,
            lastName:lastName,
            contactNo:contactNo,
            account:account,
            roleName: roleName,
            roleId: roleId


        }, function (data) {


            if (data.errors != null) {

                if(data.errors.firstName){
                    var p = document.getElementById('updateFnameError');
                    p.innerHTML = data.errors.firstName[0];
                }

                if(data.errors.lastName){
                    var p = document.getElementById('updateLnameError');
                    p.innerHTML = data.errors.lastName[0];
                }


                if(data.errors.contactNo){
                    var p = document.getElementById('updateContactNoError');
                    p.innerHTML = data.errors.contactNo[0];
                }


                if(data.errors.account){
                    var p = document.getElementById('updateAccountError');
                    p.innerHTML = data.errors.account[0];
                }


                if(data.errors.roleName){
                    var p = document.getElementById('updateRoleError');
                    p.innerHTML = data.errors.roleName[0];
                }

            }



            if(data.success != null){
                notify({
                    type: "success", //alert | success | error | warning | info
                    title: 'USER UPDATED',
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
    //Update User End






    //Hide Validation errors after closing the modal without refreshing
    $('.modal').on('hidden.bs.modal', function () {


        
    // Add user
        $("#fNameError").html('');
        $("#lNameError").html('');
        $("#contactNoError").html('');
        $("#accountError").html('');
        $("#passwordError").html('');
        $("#roleError").html('');


    // Update user
        $('#updateFnameError').html('');
        $("#updateLnameError").html('');
        $("#updateContactNoError").html('');
        $("#updateAccountError").html('');
        $("#updateRoleError").html('');



        $('input').val(''); //Clear input values of input fields

    });



</script>
@include('includes/footer_end')