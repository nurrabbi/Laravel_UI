@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                @if (session('error'))
                    <div class="alert alert-danger"> {{ session('error') }} </div>
                @endif
                <div class="card">
                    @cannot('is_user')

                    <div class="card-header">Change Password</div>
                    <div class="card-body">

                        <h1> Hello, {{ Auth::user()->name }}! This is your settings page.</h1>

                        <form method="POST" action="{{ route('settings.password.update') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Current Password</label>
                                <input type="password" class="form-control" id="current_password" name="current_password"
                                    placeholder="Type your current password." required>
                            </div>
                            @error('current_password')
                                <div class="alert alert-danger" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="mb-3">
                                <label for="password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Password must be 8 character or more" required>
                            </div>
                            @error('password')
                                <div class="alert alert-danger" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="password_confirmation"
                                    name="password_confirmation" placeholder="Retype your new password to confirm."
                                    required>
                            </div>
                            @error('password_confirmation')
                                <div class="alert alert-danger" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                            <button type="submit" class="btn btn-primary">Change Password</button>
                        </form>
                    </div>
                    @endcannot
                </div>
            </div>
        </div>
    </div>
@endsection
