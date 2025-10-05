@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Meeting Management</h2>
            </div>
            <div class="pull-right mb-2">
                <a class="btn btn-success" href="{{ route('meetings.create') }}"> Create New Meeting</a>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Title</th>
            <th>Email</th>
            <th>Room Number</th>
            <th width="280px">Action</th>
        </tr>
        @foreach ($meetings as $meeting)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $meeting->title }}</td>
            <td>{{ $meeting->email }}</td>
            <td>{{ $meeting->room_number }}</td>
            <td>
                <form action="{{ route('meetings.destroy',$meeting->id) }}" method="POST">
                    <a class="btn btn-info" href="{{ route('meetings.show',$meeting->id) }}">Show</a>
                    <a class="btn btn-primary" href="{{ route('meetings.edit',$meeting->id) }}">Edit</a>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    {!! $meetings->links() !!}
@endsection