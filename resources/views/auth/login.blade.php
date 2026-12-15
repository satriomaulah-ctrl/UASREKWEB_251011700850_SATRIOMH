@extends('layouts.public')
@section('title', 'Login')
@section('content')
<div class="login-wrap">
    <div class="login-card">
        <h1 class="h3 text-center mb-1">Login</h1>
        <p class="text-center text-muted small mb-4">Masuk untuk mengelola menu dessert</p>
        <form method="POST" action="{{ route('login.process') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" autofocus>
                @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-green w-100 py-2">Masuk</button>
            <a href="{{ route('home') }}" class="d-block text-center mt-3 small">Kembali ke halaman depan</a>
        </form>
    </div>
</div>
@endsection
