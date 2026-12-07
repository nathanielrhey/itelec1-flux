@extends('layouts.app')
@section('title', 'Manage Categories — fluxPetShop')
@section('content')
<div class="page-header"><div><h1 class="page-title">Categories</h1><p class="page-subtitle">Add, edit, and delete product categories.</p></div></div>
<div class="grid-2">
    <section class="card">
        <h2 class="card-title">Add Category</h2>
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            <div class="form-group"><label class="form-label" for="name">Name</label><input id="name" name="name" class="form-control" value="{{ old('name') }}" required></div>
            <div class="form-group"><label class="form-label" for="description">Description</label><textarea id="description" name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
            <button type="submit" class="btn btn-primary">Add Category</button>
        </form>
    </section>
    <section class="card">
        <h2 class="card-title">Existing Categories</h2>
        @foreach($categories as $category)
            <div style="padding:10px 0;border-bottom:1px solid var(--border);">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                    @csrf @method('PATCH')
                    <input name="name" value="{{ $category->name }}" class="form-control" required>
                    <textarea name="description" class="form-control" rows="2" style="margin-top:8px;">{{ $category->description }}</textarea>
                    <div style="display:flex;gap:8px;margin-top:8px;">
                        <button type="submit" class="btn btn-secondary btn-sm">Update</button>
                    </div>
                </form>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
            </div>
        @endforeach
    </section>
</div>
@endsection
