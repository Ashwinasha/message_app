@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <!-- Welcome Section -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">Hello, {{ Auth::user()->name }}!</h2>
        <p class="text-muted">Here’s a quick overview of your account.</p>
    </div>

    <!-- Dashboard Cards -->
    <div class="row g-4">

        <!-- Profile Card -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-person-circle display-4 text-primary"></i>
                    </div>
                    <h5 class="card-title fw-bold">Profile</h5>
                    <p class="card-text text-muted">Update your personal information and settings.</p>
                    <a href="{{ route('profile') }}" class="btn btn-primary btn-sm">Manage Profile</a>
                </div>
            </div>
        </div>

        <!-- Messages Card -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-chat-dots display-4 text-success"></i>
                    </div>
                    <h5 class="card-title fw-bold">Messages</h5>
                    <p class="card-text text-muted">Check your inbox and send messages to other users.</p>
                    <a href="{{ route('messages.index') }}" class="btn btn-success btn-sm">Go to Messages</a>
                </div>
            </div>
        </div>

        <!-- Account Info Card -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-info-circle display-4 text-warning"></i>
                    </div>
                    <h5 class="card-title fw-bold">Account Info</h5>
                    <p class="card-text text-muted">
                        Registered Email: <strong>{{ Auth::user()->email }}</strong><br>
                        Phone: <strong>{{ Auth::user()->phone ?? 'Not set' }}</strong>
                    </p>
                </div>
            </div>
        </div>

    </div>

    

</div>
@endsection
