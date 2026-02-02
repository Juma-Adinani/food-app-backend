<!DOCTYPE html>
<html lang="en">

@include('partials._head_tag')

<body class="layout-top-nav light-skin theme-primary fixed">

    <div class="wrapper">
        @include('partials._pre_loader')
        @include('partials._navbar')

        @include('partials._sidebar')

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <div class="container-full">

                <!-- Content Header (Page header) -->
                <div class="content-header">
                    <div class="d-flex align-items-center">
                        <div class="me-auto">
                            <h3 class="page-title">{{ $title ?? '' }}</h3>
                            <div class="d-inline-block align-items-center">
                                <nav>
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item">
                                            <a href="#">
                                                <i class="fa fa-home"></i>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item" aria-current="page">{{ $page ?? '' }}</li>
                                        <li class="breadcrumb-item active" aria-current="page">{{ $title ?? '' }}</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Main content -->
                <section class="content">
                    <div class="row">
                        @yield('content')
                    </div>
                </section>
                <!-- /.content -->
            </div>
        </div>
        <!-- /.content-wrapper -->

        <!-- Content Right Sidebar -->
        @include('partials._right_sidebar')
        <!-- /.Content Right Sidebar -->

        @include('partials._footer')

        <!-- Control Sidebar -->
        @include('partials._control_sidebar')
        <!-- /.control-sidebar -->

        <!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
        <div class="control-sidebar-bg"></div>

    </div>
    <!-- ./wrapper -->

    <!-- ./side demo panel -->
    @include('partials._side_demo_panel')
    <!-- Sidebar -->

    @include('partials._chat_box')

    <!-- Page Content overlay -->


    <!-- Vendor JS -->
    @include('partials._script_tag')

</body>

</html>
