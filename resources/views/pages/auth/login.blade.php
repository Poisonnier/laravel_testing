@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="text-center mb-4">Login</h3>

        <form method="POST" action="">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" id="email" name="email" class="form-control" required autofocus>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <div class="text-center mt-3">
            <small>Don’t have an account? <a href="#">Register</a></small>
        </div>
    </div>
</div>
@endsection
