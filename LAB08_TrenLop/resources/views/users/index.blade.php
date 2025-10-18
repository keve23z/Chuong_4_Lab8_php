@extends('layouts.app')

@section('content')
<h2>Danh sách User kèm Profile</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Email</th>
        <th>Địa chỉ</th>
        <th>SĐT</th>
    </tr>
    @foreach($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->profile->address ?? 'Chưa có' }}</td>
        <td>{{ $user->profile->phone ?? 'Chưa có' }}</td>
    </tr>
    @endforeach
</table>
@endsection
