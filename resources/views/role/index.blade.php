@extends('app')
@section('content')
    <div class="table-responsive">
        <div align="right" class="mb-2">
            <a href="{{ route('role.create') }}" class="btn btn-primary btn-sm" >Create</a>
        </div>
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $index => $v)
                <tr>
                    <td>{{ $index +1 }}</td>
                    <td>{{ $v->name }}</td>
                    <td>
                        <a href="{{ route('role.edit', $v->id) }}" class="btn btn-success btn-sm">Edit</a>
                        <form action="{{ route('role.destroy', $v->id) }}" method="post" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin di hapus?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
