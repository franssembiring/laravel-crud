@extends('app')

@section('content')
    <div class="table-responsive">
        <div align="right" class="mb-2">
            <a href="{{ route('product.create') }}" class="btn btn-primary btn-sm">Create</a>
        </div>
        <table class="table table-bordered align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Photo</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $index => $v)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $v->category->name ?? '-' }}</td>
                        <td class="fw-semibold">{{ $v->name }}</td>
                        <td>Rp. {{ number_format($v->price, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if ($v->photo)
                                <img src="{{ asset('storage/' . $v->photo) }}" alt="{{ $v->name }}" width="80"
                                    height="80" class="rounded shadow-sm" style="object-fit: cover">
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>
                        <td>{{ $v->description }}</td>
                        <td class="text-center">
                            <a href="{{ route('product.edit', $v->id) }}" class="btn btn-success btn-sm">Edit</a>
                            <form action="{{ route('product.destroy', $v->id) }}" method="post" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
