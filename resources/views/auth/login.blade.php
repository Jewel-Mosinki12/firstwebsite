@extends('layouts.app')

@section('content')
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <img src="{{ asset('images/ub_logo.png') }}" alt="UB Logo" class="login-logo">
            <h2>System Login</h2>
            <p>Department of Computer Science & ICT Portal</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="ub-form">
            @csrf <div class="form-group">
                <label for="staff_id">Staff / Student ID</label>
                <input type="text" name="staff_id" id="staff_id" 
                       class="form-control @error('staff_id') is-invalid @enderror" 
                       placeholder="Enter your 9-digit ID" required autofocus>
                @error('staff_id')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" 
                       class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-ub-primary">LOGIN</button>
        </form>
        
        <footer class="login-footer">
            <p>&copy; {{ date('Y') }} University of Botswana</p>
            <p class="dept-text">Faculty of Science</p>
        </footer>
    </div>
</div>

<style>
    :root { 
        --ub-blue: #004a99; 
        --ub-light: #f8fafc; 
        --ub-border: #cbd5e1; 
        --ub-error: #dc2626;
    }

    .login-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 90vh;
        background-color: var(--ub-light);
        padding: 20px;
    }

    .login-card {
        background: white;
        padding: 50px; /* Increased padding for internal space */
        border-radius: 16px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        width: 100%;
        max-width: 480px; /* Wider form container */
        text-align: center;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .login-logo {
        height: 90px;
        margin-bottom: 25px;
    }

    .login-header h2 {
        color: var(--ub-blue);
        margin-bottom: 8px;
        font-weight: 800;
        font-size: 1.75rem;
    }

    .login-header p {
        color: #475569;
        font-size: 0.95rem;
        margin-bottom: 35px;
    }

    .form-group {
        text-align: left;
        margin-bottom: 24px;
    }

    .form-group label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 10px;
    }

    .form-control {
        width: 100%;
        padding: 14px 18px; /* Slightly larger inputs */
        border: 2px solid var(--ub-border);
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.2s ease-in-out;
        box-sizing: border-box;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--ub-blue);
        box-shadow: 0 0 0 4px rgba(0, 74, 153, 0.15);
    }

    .btn-ub-primary {
        width: 100%;
        background: var(--ub-blue);
        color: white;
        border: none;
        padding: 16px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-top: 10px;
    }

    .btn-ub-primary:hover {
        background: #003d80;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 74, 153, 0.2);
    }

    .btn-ub-primary:active {
        transform: translateY(0);
    }

    .error-msg {
        color: var(--ub-error);
        font-size: 0.85rem;
        margin-top: 6px;
        display: block;
    }

    .login-footer {
        margin-top: 40px;
        border-top: 1px solid #e2e8f0;
        padding-top: 25px;
        font-size: 0.8rem;
        color: #64748b;
    }

    .dept-text {
        color: var(--ub-blue);
        font-weight: 700;
        margin-top: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>
@endsection