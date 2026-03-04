@extends('layouts.master')

@section('title', 'Bảng cửu chương')

@section('content')
    <h1>Bảng cửu chương {{ $n }}</h1>

    @if($error)
        <div class="alert alert-danger">
            Lỗi: "{{ $n }}" không phải là một số hợp lệ! Vui lòng nhập số.
        </div>
    @else
        <div class="card" style="width: 18rem;">
            <ul class="list-group list-group-flush">
                @for($i = 1; $i <= 10; $i++)
                    <li class="list-group-item">
                        {{ $n }} x {{ $i }} = <b>{{ $n * $i }}</b>
                    </li>
                @endfor
            </ul>
        </div>
    @endif
@endsection