@extends('layouts.main_layout', ['title' => 'Dashboard', 'page' => 'dashboard'])
@section('content')
    @foreach ($dashboards as $dashboard)
        <div class="col-xl-3 col-lg-6 col-12">
            <div class="box">
                <div class="box-body">
                    <div class="d-flex align-items-start">
                        {{-- <div>
                            <img src="{{ asset('images/food/' . $dashboard['image'] . '.png') }}" class="w-80 me-20"
                                alt="" />
                        </div> --}}
                        <div>
                            <h2 class="my-0 fw-700">{{ $dashboard['total'] }}</h2>
                            <p class="text-fade mb-0">{{ $dashboard['title'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection
