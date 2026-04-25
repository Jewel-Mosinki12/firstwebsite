@extends('layouts.app')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <img src="{{ asset('images/ub_logo.png') }}" alt="UB Logo" class="auth-logo">
            <h2>Account Security</h2>
            <p>For your security, please update your default password before proceeding to the portal.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>@foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="auth-form">
            @csrf
            
            <div class="form-group">
                <label for="current_password">Current Password (Staff ID)</label>
                <input type="password" name="current_password" id="current_password" 
                       class="form-input" placeholder="Enter your current Staff ID" required>
            </div>

            <div class="form-group">
                <label for="new_password">New Secure Password</label>
                <input type="password" name="new_password" id="new_password" 
                       class="form-input" placeholder="Minimum 8 characters" required>
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">Confirm New Password</label>
                <input type="password" name="new_password_confirmation" id="new_password_confirmation" 
                       class="form-input" placeholder="Repeat your new password" required>
            </div>

            <button type="submit" class="btn-primary-auth">UPDATE PASSWORD & CONTINUE</button>
        </form>

        <div class="auth-footer">
            <small>Department of Computer Science & ICT</small>
        </div>
    </div>
</div>
@endsection


<style>
    :root {
        --ub-blue: #004a99;
        --ub-light: #f8fafc;
        --ub-border: #cbd5e1;
        --ub-error: #dc2626;
    }

    .auth-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 90vh;
        background-color: var(--ub-light);
        padding: 20px;
    }

    .auth-card {
        background: white;
        padding: 40px; /* Increased padding for better spacing */
        border-radius: 16px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        max-width: 400px; /* Limit width for better readability */
        width: 100%;
    }

    .auth-header {
        text-align: center;
        margin-bottom: 30px; /* Increased margin for better separation */
    }

    .auth-logo {
        width: 80px; /* Slightly smaller logo for a more compact header */
        margin-bottom: 15px; /* More space between logo and text */
    }

    .auth-form .form-group {
        margin-bottom: 20px; /* Increased spacing between form groups */
    }

    .form-input {
        width: 100%;
        padding: 12px; /* More padding for better usability */
        border-radius: 8px;
        border: 1px solid var(--ub-border);
    }

    .btn-primary-auth {
        width: 100%;
        padding: 12px; /* More padding for a more prominent button */
        background-color: var(--ub-blue);
        color: white;
        border-radius: 8px;
        font-weight: bold;
    }

    .auth-footer {
        text-align: center;
        margin-top: 30px; /* Increased margin for better separation from form */
    }
    .auth-footer small {
        color: #475569;
    }
    </style>