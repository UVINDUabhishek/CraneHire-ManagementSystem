@include('includes.header_account')



<!-- Begin page -->

<!--Background Image-->
{{--<div class="accountbg" style="background-image:url('assets/images/image.png')"> </div>--}}

<!--Background Color-->
<div class="accountbg" style="background: rgb(215, 215, 215);"> </div>


<div class="wrapper-page" >

    <div class="card" style="background-color: rgb(255, 255, 255);">
        <div class="card-body">

            <h3 class="text-center m-0">
                <a href="index" class="logo logo-admin"><img src="assets/images/login_logo.png" height="90" alt="logo"></a>
            </h3>

            <div class="p-3">
                <h4 class="text-muted font-18 m-b-5 text-center">Welcome Back !</h4>
                <p class="text-muted text-center">Sign in to continue</p>

                @if(\Session::has('error'))
                    <div class="alert alert-danger alert-dismissible ">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <p>{{ \Session::get('error') }}</p>
                    </div>
                @endif

                @if(\Session::has('warning'))
                    <div class="alert alert-warning alert-dismissible ">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <p>{{ \Session::get('warning') }}</p>
                    </div>
                @endif


                <form class="form-horizontal m-t-30" action="{{ route('login') }}" method="POST">

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username"
                               placeholder="Enter username">
                        <small class="text-danger">{{ $errors->first('username') }}</small>
                    </div>

                    <div class="form-group">
                        <label for="pass">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter password">
                        <small class="text-danger">{{ $errors->first('password') }}</small>
                    </div>
                    <input type="hidden" name="_token" value="{{ Session::token() }}">

                    <div class="form-group row m-t-20">
                        <div class="col-sm-6">
                            <div class="custom-control custom-checkbox">
                                <input style="color: black;" type="checkbox" class="custom-control-input" name="rememberme" id="customControlInline">
                                <label class="custom-control-label" for="customControlInline">Remember me</label>
                            </div>
                        </div>

                        <div class="col-sm-6 text-right">
                            <button class="btn btn-primary w-md waves-effect waves-light" type="submit" style="background-color: #29297d;">Log In</button>
                        </div>
                    </div>




                </form>
            </div>

        </div>
    </div>

    {{-- <div class="m-t-20 text-center">
        <p style="color:rgb(111, 111, 111)" class="font-500">Don't have an account ?
            <a href="{{route('clientSignup')}}" style="color:rgb(10, 0, 156)" class="font-500 font-14 font-secondary"> Sign Up </a>
        </p>


    </div> --}}

</div>



@include('includes.footer_account')