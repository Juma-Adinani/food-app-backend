@extends('layouts.main_layout', ['title' => 'Customer Feedback Owners', 'page' => 'Comments'])
@section('content')
    <div class="table-responsive">
        <table class="table table-sm table-hover table-striped table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Comment</th>
                    <th>Commented By</th>
                    <th>date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($comments as $comment)
                    @php
                        $name = $comment->users->first_name . ' ' . $comment->users->last_name;
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $comment->message }}</td>
                        <td>{{ $name }}</td>
                        <td>{{ \Carbon\Carbon::parse($comment->created_at)->format('d F Y, H:i:s') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
