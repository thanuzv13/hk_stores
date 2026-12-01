@extends('layouts.app')

@section('title', 'Register - Vaishnava Songs')

@section('content')
    <div style="max-width: 500px; margin: 40px auto; background-color: var(--bg-white); border-radius: var(--border-radius-md); border: 1px solid var(--border-color); padding: 40px; box-shadow: 0 6px 20px var(--shadow-color);">
        <h1 style="text-align: center; margin-bottom: 30px; font-size: 2rem; color: var(--primary-saffron-dark);">Create Account</h1>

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

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="reg-name">Full Name</label>
                <input type="text" id="reg-name" name="name" value="{{ old('name') }}" class="form-control" placeholder="Bhakta Das" required autofocus>
            </div>

            <div class="form-group">
                <label for="reg-email">Email Address</label>
                <input type="email" id="reg-email" name="email" value="{{ old('email') }}" class="form-control" placeholder="yourname@gmail.com" required>
            </div>

            <div class="form-group">
                <label for="reg-password">Password</label>
                <input type="password" id="reg-password" name="password" class="form-control" placeholder="Enter secure password" required>
            </div>

            <div class="form-group">
                <label for="reg-password-conf">Confirm Password</label>
                <input type="password" id="reg-password-conf" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;">Register</button>
        </form>

        <div style="margin-top: 25px; text-align: center; font-size: 0.95rem; color: var(--text-muted);">
            Already have an account? <a href="{{ route('login') }}" style="font-weight: 600; color: var(--primary-saffron);">Login Here</a>
        </div>
    </div>
@endsection
