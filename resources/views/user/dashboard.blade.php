@extends('layouts.user')

@section('content')
<div class="container mt-5">
    <div class="alert alert-success">
        Selamat datang, <strong>{{ auth()->user()->name }}</strong> 🎉
    </div>
</div>
@endsection
