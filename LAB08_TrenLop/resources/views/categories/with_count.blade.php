@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Thống kê sản phẩm theo danh mục</h1>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tên danh mục</th>
                <th>Số sản phẩm</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->products_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
