@extends('layouts.main_layout', ['title' => 'Order detail', 'page' => 'Order detail list'])
@section('content')
    <div class="row" id="download-resit">
        <div class="col-12">
            <div class="row">
                <div class="col-md-12">
                    <div class="box">
                        <div class="box-body">
                            <div class="d-flex align-items-center">
                                <img class="me-10 rounded-circle avatar avatar-xl b-2 border-primary"
                                    src="{{ asset('images/avatar/profile.png') }}" alt="">
                                <div>
                                    <h4 class="mb-0">{{ $data['customerName'] }}</h4>
                                    <span class="fs-14 text-info">Customer</span>
                                </div>
                            </div>
                        </div>
                        <div class="box-body border-bottom">
                            <div class="d-flex align-items-center">
                                <i class="fa fa-phone me-10 fs-24"></i>
                                <h4 class="mb-0">{{ $data['customerPhone'] }}</h4>
                            </div>
                        </div>
                        <div class="box-body border-bottom">
                            <div class="d-flex align-items-center">
                                <i class="fa fa-map-marker me-10 fs-24"></i>
                                <h4 class="mb-0 text-black">{{ $data['customerLocation'] }}</h4>
                            </div>
                        </div>
                        {{-- <div class="box-body">
                        <h4 class="mb-10">Order Nots</h4>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </div> --}}
                    </div>
                </div>
                <div class="col-md-12">
                    {{-- <div class="box">
                    <div class="box-body">
                        <ol class="c-progress-steps">
                            <li class="c-progress-steps__step  done"><span>Order Created</span></li>
                            <li class="c-progress-steps__step  done"><span>Payment Success</span></li>
                            <li class="c-progress-steps__step  current"><span>On Delivery</span></li>
                            <li class="c-progress-steps__step"><span>Order Delivered</span></li>
                        </ol>
                    </div>
                </div> --}}
                    <div class="box">
                        <div class="box-body">
                            <div class="table-responsive-xl">
                                <table class="table product-overview">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th style="min-width: 300px;">Product info</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th style="text-align:center">Total</th>
                                            {{-- <th style="text-align:center">Action</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $orderedPrice = 0;
                                        @endphp
                                        @foreach ($data['orderDetails'] as $item)
                                            @php
                                                $totalPrice = $item->foods->price * $item->quantity;
                                                $orderedPrice += $totalPrice;
                                            @endphp
                                            <tr>
                                                <td>
                                                    <img src="data:image/{{ $item->foods->image_format }};base64,{{ $item->foods->image }}"
                                                        alt="" width="80">
                                                </td>
                                                <td>
                                                    <h6>{{ $item->foods->name }}</h6>
                                                    {{-- <h4>Instant Pot Pad Thai</h4> --}}
                                                </td>
                                                <td>{{ number_format($item->foods->price, 0) }}</td>
                                                <td width="70">
                                                    <input type="number" disabled class="form-control"
                                                        placeholder="{{ $item->quantity }}" min="0" max="5">
                                                </td>
                                                <td width="100" align="center" class="fw-900">
                                                    {{ number_format($totalPrice, 0) }}
                                                </td>
                                                {{-- <td align="center">
                                                <a href="javascript:void(0)" class="btn btn-circle btn-primary btn-xs"
                                                    title="" data-toggle="tooltip" data-original-title="Delete"><i
                                                        class="ti-trash"></i>
                                                </a>
                                            </td> --}}
                                            </tr>
                                        @endforeach
                                        <tr class="bg-danger">
                                            <td colspan="5">
                                                <div class="d-flex flex-row justify-content-between">
                                                    <strong>Ordered Price: </strong>
                                                    <strong>{{ number_format($orderedPrice) . ' TZS' }}</strong>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <div class="d-flex justify-content-end mt-4 mx-2">
            <a href="#" class="btn btn-sm btn-primary text-white bg-blue-500 hover:bg-blue-600" id="download-btn"><i
                    class="fa fa-download"></i> Print receipt</a>
            <a href="#" class="btn btn-sm btn-success bg-green-500 text-white hover:bg-green-600 d-none"
                id="loading-btn"><i class="fa fa-spinner fa-spin"></i> Downloading...</a>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <script>
        document.getElementById('download-btn').addEventListener('click', function() {
            const downloadBtn = document.getElementById('download-btn');
            const loadingBtn = document.getElementById('loading-btn');
            const element = document.getElementById('download-resit');

            // Show loading button and hide download button
            downloadBtn.classList.add('d-none');
            loadingBtn.classList.remove('d-none');

            html2pdf().from(element).save(
                '{{ $data['customerName'] }}-order-resit.pdf').then(
                () => {
                    // Show download button and hide loading button after the download is complete
                    loadingBtn.classList.add('d-none');
                    downloadBtn.classList.remove('d-none');
                });
        });
    </script>
@endsection
