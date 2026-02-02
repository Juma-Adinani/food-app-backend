@extends('layouts.main_layout', ['title' => 'Restaurant Owners', 'page' => 'Owners'])
@section('content')
    <div class="row mb-3">
        @include('global.alertMessage')
        <div class="col-12 d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                data-bs-target="#addOwnerModal">
                <i class="fa fa-plus"></i>
                Add Owner
            </button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover table-striped table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fullname</th>
                    <th>Role</th>
                    <th>email</th>
                    <th>Phone</th>
                    <th>Restaurant</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($owners as $user)
                    @php
                        $name = $user->first_name . ' ' . $user->last_name;
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $name }}</td>
                        <td>{{ $user->role }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone }}</td>
                        <td>{{ $user->workers->restaurants->name }}</td>
                        <td>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#updateOwnerModal{{ $user->id }}">
                                <i class="fa fa-pen text-primary"></i>
                            </a>
                            {{-- &nbsp;|&nbsp;
                            <a href="#" data-bs-toggle="modal" data-bs-target="#deleteOwnerModal{{ $user->id }}">
                                <i class="fa fa-trash text-danger"></i>
                            </a> --}}
                        </td>
                    </tr>
                    @include('components.modals.edit-owner')
                    @include('components.modals.delete-owner')
                @endforeach
            </tbody>
        </table>
    </div>
    @include('components.modals.add-owner')
@endsection
