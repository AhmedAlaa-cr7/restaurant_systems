
@extends('layouts.admin')

@section('content')

<h2 class="mb-4">Manage Restaurant Meals</h2>

<!-- Add Meal Form -->

<div class="card shadow-sm p-4 mb-4">

    <h4 class="mb-3">Add New Meal</h4>

    <form action="{{ route('meals.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Meal Name</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   placeholder="Enter meal name"
                   value="{{ old('name') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Meal Price</label>

            <input type="number"
                   name="price"
                   class="form-control"
                   step="0.01"
                   min="0"
                   placeholder="Enter price"
                   value="{{ old('price') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>

            <select name="category_id" class="form-select" required>

                <option value="">Select Category</option>

                @foreach($categories as $category)

                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>

                @endforeach

            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Add Meal
        </button>

    </form>

</div>

<!-- Display Meals -->

<h4 class="mb-3">All Meals</h4>

<table class="table table-bordered table-striped">

    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Meal Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

        @forelse($meals as $meal)

            <tr>

                <td>{{ $meal->id }}</td>

                <td>{{ $meal->name }}</td>

                <td>{{ $meal->category->name }}</td>

                <td>{{ $meal->price }} EGP</td>

                <td>

                    <form action="{{ route('meals.destroy', $meal) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this meal?')">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="5" class="text-center">
                    No meals available.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

@endsection
