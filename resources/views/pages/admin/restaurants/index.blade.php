@extends('layouts.main_layout', ['title' => 'Restaurants', 'page' => 'Restaurants List'])
@section('content')
    <div class="row mb-3">
        @include('global.alertMessage')
        {{-- <div class="col-12 d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addRestaurantModal">
                <i class="fa fa-plus"></i>
                Add Restaurant
            </button>
        </div> --}}
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover table-striped table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Location</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($restaurants as $restaurant)
                    @php
                        $name = $restaurant->name;
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $name }}</td>
                        <td>{{ $restaurant->address }}</td>
                        <td>{{ $restaurant->location }}</td>
                        <td>
                            <a href="#" data-bs-toggle="modal"
                                data-bs-target="#updateRestaurantModal{{ $restaurant->id }}">
                                <i class="fa fa-pen text-primary"></i>
                            </a>
                            {{-- &nbsp;|&nbsp;
                            <a href="#" data-bs-toggle="modal" data-bs-target="#deleteOwnerModal{{ $restaurant->id }}">
                                <i class="fa fa-trash text-danger"></i>
                            </a> --}}
                        </td>
                    </tr>
                    @include('components.modals.edit-restaurant')
                    @include('components.modals.delete-restaurant')
                @endforeach
            </tbody>
        </table>
    </div>
    @include('components.modals.add-restaurant')
@endsection
