@extends('layouts.app')

@section('content')
<div class="container col-md-6 mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="mb-4 text-center">My Profile</h3>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Profile Picture Preview -->
                <div class="text-center mb-4">
                    @if(Auth::user()->profile_picture)
                        <img src="{{ asset('storage/profiles/' . Auth::user()->profile_picture) }}" 
                             width="120" height="120" class="rounded-circle border shadow-sm mb-2">
                    @else
                        <div class="rounded-circle bg-light d-inline-block mb-2" style="width:120px; height:120px; line-height:120px;">
                            <i class="bi bi-person" style="font-size:2rem; color:#888;"></i>
                        </div>
                    @endif
                </div>

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', Auth::user()->name) }}" required>
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', Auth::user()->email) }}" required>
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', Auth::user()->phone) }}">
                    @error('phone')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Profile Picture Upload -->
                <div class="mb-3">
                    <label for="profile_picture" class="form-label">Profile Picture</label>
                    <input type="file" name="profile_picture" id="profile_picture" class="form-control @error('profile_picture') is-invalid @enderror">
                    @error('profile_picture')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Save Button -->
                <div class="d-grid mt-3">
                    <button type="submit" class="btn btn-primary btn-lg" style="border-radius:10px;">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
