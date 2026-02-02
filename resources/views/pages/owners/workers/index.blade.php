@extends('layouts.main_layout', ['title' => 'Restaurant Employees', 'page' => 'Emmployees list'])
@section('content')
    <div class="row mb-3">
        @include('global.alertMessage')
        <div class="col-12 d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                data-bs-target="#addWorkerModal">
                <i class="fa fa-plus"></i>
                Add Employee
            </button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover table-striped table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fullname</th>
                    <th>email</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($workers->count() == 0)
                    <tr>
                        <td colspan="10">Employees not yet registered for now!</td>
                    </tr>
                @else
                    @foreach ($workers as $user)
                        @php
                            $name = $user->first_name . ' ' . $user->last_name;
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone }}</td>
                            <td>
                                <a href="#" data-bs-toggle="modal"
                                    data-bs-target="#updateWorkerModal{{ $user->id }}">
                                    <i class="fa fa-pen text-primary"></i>
                                </a>
                                {{-- &nbsp;|&nbsp;
                       <a href="#" data-bs-toggle="modal" data-bs-target="#deleteWorkerModal{{ $user->id }}">
                           <i class="fa fa-trash text-danger"></i>
                       </a> --}}
                            </td>
                        </tr>
                        @include('components.modals.edit-worker')
                        @include('components.modals.delete-worker')
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
    @include('components.modals.add-worker')
@endsection
