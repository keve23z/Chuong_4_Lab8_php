@extends('layouts.app')

@section('content')
    <h1>Expensive Products (Giá > 100.000)</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Giá</th>
        </tr>
        @foreach ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ number_format($product->price) }} đ</td>
            </tr>
        @endforeach
    </table>
@endsection
