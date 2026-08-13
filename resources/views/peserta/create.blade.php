@extends('app')
@section('content')
    <form action="{{ route('store-peserta') }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Nama</label>
            <input type="text" class="form-control" name="name">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Age</label>
            <input type="number" class="form-control" name="age">
        </div>
         <div class="mb-3">
            <label for="" class="form-label">Email</label>
            <input type="email" class="form-control" name="email">
            <div class="mb-3">
            <label for="" class="form-label">Address</label>
            <textarea name="address" id="" cols="30" rows="5" class="form-control"></textarea>
        <div class="mb-3">
            <button class="btn btn-primary" type="submit">Simpan</button>
        </div>
    </form>
@endsection
