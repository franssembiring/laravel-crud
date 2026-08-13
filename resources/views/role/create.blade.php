@extends('app')
@section('content')
    <form action="{{ route('role.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Name</label>
            <input type="text" name="name" class="form-label">
        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_active" id="radioDefault1">
                <label class="form-check-label" for="radioDefault1" checked value="1">
                    Active
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_active" id="radioDefault2">
                <label class="form-check-label" for="radioDefault2" value="0">
                    In-Active
                </label>
            </div>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Kirim</button>
        </div>
    </form>
@endsection
