<!DOCTYPE html>
<html lang="en">

@include('partials._head_tag')

<body class="hold-transition theme-primary bg-img" style="background-image: url({{ asset('images/auth-bg/bg-1.jpg') }})">

    <div class="container" style="margin-top: 130px">
        <div class="row align-items-center justify-content-md-center h-p100">
            <div class="col-12">
                <div class="row justify-content-center g-0">
                    <div class="col-lg-5 col-md-5 col-12">
                        <div class="bg-white rounded10 shadow-lg">
                            <div class="content-top-agile p-20 pb-0">
                                @if (Route::currentRouteName() == 'login')
                                    <h2 class="text-primary">Login</h2>
                                    <p class="mb-0">Login in to proceed.</p>
                                @else
                                    <h2 class="text-primary">Change Password</h2>
                                    <p class="mb-0">Reset your password now!</p>
                                @endif
                            </div>
                            @include('global.alertMessage')
                            <div class="p-40">
                                @yield('content')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('partials._script_tag')

</body>

</html>
