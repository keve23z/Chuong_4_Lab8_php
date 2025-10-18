@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Sửa sản phẩm</h1>
    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <x-input label="Tên sản phẩm" name="name" :value="$product->name" />
        <x-input label="Giá" name="price" type="number" step="0.01" :value="$product->price" />
        <x-input label="Tồn kho" name="stock" type="number" :value="$product->stock" />

        <div class="mb-3">
            <label for="category_id" class="form-label">Danh mục</label>
            <select name="category_id" id="category_id" class="form-select">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Cập nhật</button>
    </form>
</div>
@endsection
