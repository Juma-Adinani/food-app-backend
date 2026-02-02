@extends('layouts.main_layout', ['title' => 'Customer Orders', 'page' => 'Orders'])
@section('content')
    <div class="col-12">
        <div class="box">
            <div class="box-body">
                <div class="table-responsive rounded card-table">
                    <table class="table border-no" id="example1">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Order Number</th>
                                <th>Date</th>
                                <th>Customer Name</th>
                                <th>Delivery Method</th>
                                <th>Location</th>
                                <th>Ordered Price (TZS)</th>
                                {{-- <th>Ordered to</th> --}}
                                {{-- <th></th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @if ($orders->count() == 0)
                                <tr class="bg-danger">
                                    <td colspan="10">
                                        <strong>No available order yet!</strong>
                                    </td>
                                </tr>
                            @else
                                @foreach ($orders as $order)
                                    @php
                                        $date = \Carbon\Carbon::parse($order->created_at)->format('F d Y');
                                        $time = \Carbon\Carbon::parse($order->created_at)->format('h: i A');
                                        $fullname =
                                            $order->customers->first_name .
                                            ' ' .
                                            $order->customers->middle_name .
                                            ' ' .
                                            $order->customers->last_name;
                                        $phone = $order->customers->phone;
                                        $location = $order->location;

                                        $color = '';
                                        $deliverMethod = $order->delivery_method;

                                        if ($deliverMethod == 'pick-up') {
                                            $color = 'success';
                                        }

                                        if ($deliverMethod == 'delivery') {
                                            $color = 'primary';
                                        }
                                    @endphp
                                    <tr class="hover-primary">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <a
                                                href="{{ route('orders.detail', ['orderId' => substr($order->order_id, 1), 'name' => $fullname, 'phone' => $phone, 'location' => $location]) }}">{{ $order->order_id }}</a>
                                        </td>
                                        <td>{{ $date }},<span class="fs-12"> {{ $time }}</span></td>
                                        <td>{{ $fullname }}</td>
                                        <td>
                                            <strong class="badge bg-{{ $color }}">{{ $deliverMethod }}</strong>
                                        </td>
                                        <td>{{ $location }}</td>
                                        <td>{{ number_format($order->ordered_price, 0) }}</td>
                                        {{-- <td>
                                            <span class="badge badge-pill badge-primary-light">{{ $location }}</span>
                                        </td> --}}
                                        {{-- <td>
                                            <div class="btn-group">
                                                <a class="hover-primary dropdown-toggle no-caret"
                                                    data-bs-toggle="dropdown"><i class="fa fa-ellipsis-h"></i></a>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="#">Accept
                                                        Order</a>
                                                    <a class="dropdown-item" href="#">Reject
                                                        Order</a>
                                                </div>
                                            </div>
                                        </td> --}}
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
