@extends('app')
@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('menu.store') }}" method="post">
                @csrf
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="" class="form-label fw-semibold">Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter Name">
                    </div>
                    <div class="col-6">
                        <label for="" class="form-label fw-semibold">Parent</label>
                        <select name="parent_id" id="" class="form-select">
                            <option value=""></option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="" class="form-label fw-semibold">Icon</label>
                        <input type="text" class="form-control" name="icon" placeholder="Enter Icon">
                    </div>
                    <div class="col-6">
                        <label for="" class="form-label fw-semibold">Url</label>
                        <input type="text" class="form-control" name="url" placeholder="Enter Url">
                    </div>
                    <div class="col-6">
                        <label for="" class="form-label fw-semibold">Sort Order</label>
                        <input type="number" class="form-control" name="sort_order">
                    </div>
                    <div class="col-6">
                        <label for="" class="form-label">Status *</label>
                        <input type="radio" name="is_active" value="1" checked>is_active
                        <input type="radio" name="radio" name="is_active" value="0"> In-Active
                    </div>
                    <div class="col-6">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
