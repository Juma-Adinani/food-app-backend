@extends('layouts.auth_layout')
@section('content')
    <form action="{{ route('loginAction') }}" method="post">
        @csrf
        <div class="form-group">
            <div class="input-group mb-3">
                <span class="input-group-text bg-transparent">
                    <i class="fa fa-user"></i>
                </span>
                <input type="text" class="form-control ps-15 bg-transparent" name="email_or_phone" placeholder="Username">
            </div>
        </div>
        <div class="form-group">
            <div class="input-group mb-3">
                <span class="input-group-text  bg-transparent">
                    <i class="fa fa-lock"></i>
                </span>
                <input type="password" name="password" class="form-control ps-15 bg-transparent" placeholder="Password">
            </div>
        </div>
        <div class="row">
            <div class="col-12 d-flex justify-content-end">
                <div class="fog-pwd text-end">
                    <a href="{{ route('change-password') }}" class="hover-warning"><i class="fa fa-lock"></i> Change
                        pwd?</a><br>
                </div>
            </div>
            <!-- /.col -->
            <div class="col-12 text-center">
                <button type="submit" class="btn btn-danger mt-10">LOGIN</button>
            </div>
            <!-- /.col -->
        </div>
    </form>
    {{-- <div class="text-center">
        <p class="mt-15 mb-0">Don't have an account? <a href="auth_register.html" class="text-warning ms-5">Sign Up</a></p>
    </div> --}}
@endsection
