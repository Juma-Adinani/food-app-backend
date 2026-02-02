@extends('layouts.main_layout', ['title' => 'Menu List', 'page' => 'Menus'])
@section('content')
    @if ($foods->count() == 0)
        <div class="col-12">
            <div class="alert alert-warning">No available Foods Uploaded!</div>
        </div>
    @else
        @foreach ($foods as $food)
            <div class="col-xxxl-3 col-xl-4 col-lg-6 col-12">
                <div class="box food-box">
                    <div class="box-body text-center">
                        <div class="menu-item">
                            <img src="data:image/{{ $food->image_format }};base64,{{ $food->image }}" class="img-fluid w-p75"
                                alt=""/>
                        </div>
                        <div class="menu-details text-center">
                            <h4 class="mt-20 mb-10">{{ $food->name }}</h4>
                            <p>{{ $food->type }}</p>
                        </div>
                        {{-- <div class="act-btn d-flex justify-content-between">
                            <div class="text-center mx-5">
                                <a href="#"
                                    class="waves-effect waves-circle btn btn-circle btn-success-light btn-xs mb-5"><i
                                        class="fa fa-eye-slash"></i></a>
                                <small class="d-block">View</small>
                            </div>
                            <div class="text-center mx-5">
                                <a href="#"
                                    class="waves-effect waves-circle btn btn-circle btn-danger-light btn-xs mb-5"><i
                                        class="fa fa-edit"></i></a>
                                <small class="d-block">Edit</small>
                            </div>
                            <div class="text-center mx-5">
                                <a href="#"
                                    class="waves-effect waves-circle btn btn-circle btn-primary-light btn-xs mb-5"><i
                                        class="fa fa-trash"></i></a>
                                <small class="d-block">Delete</small>
                            </div>
                            <div class="text-center mx-5">
                                <a href="#"
                                    class="waves-effect waves-circle btn btn-circle btn-info-light btn-xs mb-5"><i
                                        class="fa fa-plus-square-o"></i></a>
                                <small class="d-block">Duplicate</small>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        @endforeach
    @endif
@endsection
