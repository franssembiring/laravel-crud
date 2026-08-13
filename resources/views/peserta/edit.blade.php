@extends('app')
@section('content')
    <form action="{{ route('update.peserta', $peserta->id) }}" method="post">
        @csrf
        @method('PUT')
        {{-- @dd($peserta) --}}
        <div class="mb-3">
            <label for="" class="form-label">Name</label>
            <input type="text" class="form-control" name="name" value="{{ $peserta->name }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Age</label>
            <input type="number" class="form-control" name="age" value="{{ $peserta->age }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="{{ $peserta->email }}">
            <div class="mb-3">
                <label for="" class="form-label">Address</label>
                <textarea name="address" id="" cols="30" rows="5" class="form-control">{{ $peserta->address }}</textarea>
                <div class="mb-3">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                </div>
    </form>
@endsection
