@extends('app')
@section('content')
    <form action="{{ route('role.update', $role->id) }}" method="post">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="" class="form-label">Name</label>
            <input type="text" name="name" value="{{ $role->name }}" class="form-label">
        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_active" id="is_active"
                    {{ $role->is_active == 1 ? 'checked' : '' }} value="1">
                <label class="form-check-label" for="is_active">
                    Active
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_active" id="is_active"
                    {{ $role->is_active == 0 ? 'checked' : '' }} value="0">
                <label class="form-check-label" for="is_active">
                    In-Active
                </label>
            </div>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Kirim</button>
        </div>
    </form>
@endsection
