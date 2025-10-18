@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Danh sách sinh viên và số môn học đã đăng ký</h1>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tên sinh viên</th>
                <th>Email</th>
                <th>Số môn học</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->courses_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
