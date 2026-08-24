@extends('app')
@section('content')
    <div class="container">
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('product.update', $edit->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="category_id" class="form-label fw-semibold">Category</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">-- Select Category --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ $edit->category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $edit->name) }}"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold">Price</label>
                            <input type="number" name="price" id="price" value="{{ old('price', $edit->price) }}"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="photo" class="form-label fw-semibold">Photo</label>
                            <input type="file" name="photo" id="photo" class="form-control">
                            @if ($edit->photo)
                                <div class="mt-2">
                                    <small class="text-muted">Current Photo:</small><br>
                                    <img src="{{ asset('storage/' . $edit->photo) }}" width="100"
                                        class="rounded shadow-sm">
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $edit->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_active" id="is_active_1"
                                    {{ $edit->is_active == 1 ? 'checked' : '' }} value="1">
                                <label class="form-check-label" for="is_active_1">
                                    Active
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_active" id="is_active_0"
                                    {{ $edit->is_active == 0 ? 'checked' : '' }} value="0">
                                <label class="form-check-label" for="is_active_0">
                                    In-Active
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Kirim</button>
                            <a href="{{ route('product.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
