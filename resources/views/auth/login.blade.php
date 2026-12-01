@extends('layouts.app')

@section('title', 'Login - Vaishnava Songs')

@section('content')
    <div style="max-width: 500px; margin: 40px auto; background-color: var(--bg-white); border-radius: var(--border-radius-md); border: 1px solid var(--border-color); padding: 40px; box-shadow: 0 6px 20px var(--shadow-color);">
        <h1 style="text-align: center; margin-bottom: 30px; font-size: 2rem; color: var(--primary-saffron-dark);">Login to Account</h1>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 20px; font-size: 0.9rem;">
                <ul style="list-style: none;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="login-email">Email Address</label>
                <input type="email" id="login-email" name="email" value="{{ old('email') }}" class="form-control" placeholder="yourname@gmail.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="login-password">Password</label>
                <input type="password" id="login-password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <div class="form-group checkbox-group">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="margin-bottom: 0; font-size: 0.95rem; color: var(--text-muted);">Remember Me</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;">Login</button>
        </form>

        <div style="margin-top: 25px; text-align: center; font-size: 0.95rem; color: var(--text-muted);">
            Don't have an account? <a href="{{ route('register') }}" style="font-weight: 600; color: var(--primary-saffron);">Register Here</a>
        </div>
    </div>
@endsection
