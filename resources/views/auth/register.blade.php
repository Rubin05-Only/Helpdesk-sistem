@extends('layouts.app')

@section('title', 'Register - Helpdesk System')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-6">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary"><i class="fas fa-headset me-2"></i>Helpdesk System</h2>
                <p class="text-muted">Create your account to submit tickets</p>
            </div>
            <div class="card shadow-sm border-0 rounded-lg">
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label text-muted fw-semibold">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required autofocus>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label text-muted fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="division" class="form-label text-muted fw-semibold">Division / Department (Optional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-building"></i></span>
                                <input type="text" class="form-control" id="division" name="division" value="{{ old('division') }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label text-muted fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label text-muted fw-semibold">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Register</button>
                        </div>
                    </form>
                    <div class="text-center mt-4">
                        <span class="text-muted">Already have an account? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Sign in here</a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
