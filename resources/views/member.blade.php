@extends('layout')
@section('contents')
    <section class="position-relative d-flex justify-content-center vw-100 vh-100">
        <div class="container position-absolute w-100 h-100">
            <table class="position-absolute w-100" style="top: 20%;">
                <thead class="text-center">
                <tr>
                    <th></th>
                    <th>아이디</th>
                    <th>비밀번호</th>
                    <th>이름</th>
                    <th>이메일</th>
                    <th></th>
                </tr>
                </thead>
                <tbody class="text-center">
                @foreach($user as $m)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$m->userid}}</td>
                        <td>{{$m->pw}}</td>
                        <td>{{$m->name}}</td>
                        <td>{{$m->email}}</td>
                        <td>
                            <button class="btn btn-danger">삭제</button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
