@extends('layouts.app')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <img src="{{ asset('images/ub_logo.png') }}" alt="UB Logo" class="auth-logo">
            <h2>Account Security</h2>
            <p>For your security, please update your default password before proceeding to the portal.</p>
        </div>

        <form action="{{ route('password.update') }}" method="POST" class="auth-form">
            @csrf
            <div class="form-group">
                <label>Current Password (Staff ID)</label>
                <input type="password" name="current_password" class="form-input" required>
            </div>

            <div class="form-group">
                <label>New Secure Password</label>
                <input type="password" name="new_password" class="form-input" placeholder="Min. 8 characters" required>
            </div>

            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="new_password_confirmation" class="form-input" required>
            </div>

            <button type="submit" class="btn-primary-auth">UPDATE PASSWORD & CONTINUE</button>
        </form>
    </div>
</div>
@endsection