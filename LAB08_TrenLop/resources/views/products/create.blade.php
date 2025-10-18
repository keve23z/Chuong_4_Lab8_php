@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tạo sản phẩm mới</h1>
    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <x-input label="Tên sản phẩm" name="name" />
        <x-input label="Giá" name="price" type="number" step="0.01" />
        <x-input label="Tồn kho" name="stock" type="number" />

        <div class="mb-3">
            <label for="category_id" class="form-label">Danh mục</label>
            <select name="category_id" id="category_id" class="form-select">
                <option value="">-- Chọn danh mục --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Tạo</button>
    </form>
</div>
@endsection
