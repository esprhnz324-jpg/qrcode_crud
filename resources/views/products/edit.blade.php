@extends('layouts.app')

@section('content')
    <h2>Edit Product</h2>
    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" value="{{ $product->name }}" required></div>
        <div class="mb-3"><label>Description</label><textarea name="description" class="form-control">{{ $product->description }}</textarea></div>
        <div class="mb-3"><label>Price</label><input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price }}" required></div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection
