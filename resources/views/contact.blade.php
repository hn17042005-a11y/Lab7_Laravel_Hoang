@extends('layouts.master')

@section('title', 'Liên hệ')

@section('content')
    <h1>Liên hệ với chúng tôi</h1>
    <form>
        <div class="mb-3">
            <label>Email của bạn</label>
            <input type="email" class="form-control" placeholder="name@example.com">
        </div>
        <button type="submit" class="btn btn-success">Gửi đi</button>
    </form>
@endsection