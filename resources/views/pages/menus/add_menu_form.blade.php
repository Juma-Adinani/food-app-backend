@extends('layouts.main_layout', ['title' => 'Add/Edit Menu', 'page' => 'Menus'])
@section('content')
    <div class="col-12">
        <div class="box">
            <div class="box-body">
                <form action="{{ route('menus.add') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-12">
                                @include('global.alertMessage')
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="fw-700 fs-16 form-label">Menu Name</label>
                                    <input type="text" value="{{ old('name') }}" name="name" class="form-control"
                                        placeholder="Food Name" required>
                                </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="fw-700 fs-16 form-label">Menu Type</label>
                                    <select name="type" id="" class="form-select form-control" required>
                                        <option value="">select type ...</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="fw-700 fs-16 form-label">Price</label>
                                    <input type="text" name="price" placeholder="Enter amount it costs"
                                        class="form-control" value="{{ old('price') }}" required>
                                </div>
                            </div>
                        </div>
                        <!--/row-->
                        {{-- <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="fw-700 fs-16 form-label">Description</label>
                                    <textarea class="form-control" name="description" placeholder="Enter description" cols="10" rows="3"
                                        required>{{ old('description') }}</textarea>
                                </div>
                            </div>
                        </div> --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="fw-700 fs-16 form-label">Upload Images</label>
                                    <input type="file" name="file" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-actions mt-10">
                        <button type="submit" class="btn btn-primary"> <i class="fa fa-check"></i> Save / Add</button>
                        <button type="reset" class="btn btn-danger">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
