<div class="container">
    <div class="row d-flex justify-content-center">
        <div class="col-8">
            @if (session('error'))
                <div>
                    <strong class="text-danger" style="padding: 10px">
                        {{ session('error') }}
                    </strong>
                </div>
            @endif

            @if (session('success'))
                <div>
                    <strong class="p-1 text-success" style="padding: 10px">
                        {{ session('success') }}
                    </strong>
                </div>
            @endif
        </div>
    </div>
</div>
