@extends('layout')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow" style="width: 380px;">
        <div class="card-body">
            <h3 class="text-center mb-4">Login</h3>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Email :</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password :</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100 mt-2">Login</button>
            </form>
        </div>
    </div>
</div>
@endsection