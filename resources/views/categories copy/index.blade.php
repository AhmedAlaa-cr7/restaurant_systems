
@extends('layouts.admin')

@section('content')

<h2 class="mb-4">Manage Categories</h2>

<div class="card p-4 shadow-sm">

    <form action="{{ route('categories.store') }}" method="POST">

        @csrf

        <label class="form-label">Category Name</label>

        <input type="text"
               name="name"
               class="form-control mb-3"
               placeholder="Enter category name"
               required>

        <button type="submit" class="btn btn-primary">
            Add Category
        </button>

    </form>

</div>

<table class="table table-bordered table-striped mt-4">

    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

        @foreach($categories as $category)

        <tr>
            <td>{{ $category->id }}</td>
            <td>{{ $category->name }}</td>

            <td>
                <form action="{{ route('categories.destroy', $category) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure?')">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">
                        Delete
                    </button>

                </form>
            </td>
        </tr>

        @endforeach

    </tbody>

</table>

@endsection
