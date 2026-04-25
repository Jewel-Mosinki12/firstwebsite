@extends('layouts.app')

@section('content')
<style>
    /* Professional UB Auth Styling */
    .auth-wrapper { 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        min-height: 90vh; 
        background: #f8fafc; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .auth-card { 
        background: white; 
        padding: 40px; 
        border-radius: 12px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
        width: 100%; 
        max-width: 500px; 
    }
    
    .auth-header { 
        text-align: center; 
        margin-bottom: 30px; 
    }
    
    .auth-logo { 
        height: 90px; 
        margin-bottom: 20px; 
    }
    
    .auth-title { 
        color: #004a99; /* University Blue */
        font-weight: 800; 
        margin-bottom: 5px; 
        font-size: 1.8rem;
    }
    
    .auth-subtitle {
        color: #64748b;
        font-size: 0.95rem;
    }

    .input-group { 
        text-align: left; 
        margin-bottom: 18px; 
    }
    
    .input-group label { 
        display: block; 
        font-weight: 600; 
        margin-bottom: 8px; 
        color: #1e293b; 
        font-size: 0.9rem;
    }
    
    .form-control { 
        width: 100%; 
        padding: 12px 15px; 
        border: 1px solid #cbd5e1; 
        border-radius: 8px; 
        box-sizing: border-box; 
        transition: border-color 0.2s;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #004a99;
        box-shadow: 0 0 0 3px rgba(0, 74, 153, 0.1);
    }
    
    .btn-confirm { 
        width: 100%; 
        background: #004a99; 
        color: white; 
        padding: 14px; 
        border: none; 
        border-radius: 8px; 
        font-weight: bold; 
        font-size: 1rem;
        cursor: pointer; 
        margin-top: 10px; 
        transition: background 0.2s;
    }
    
    .btn-confirm:hover {
        background: #003366;
    }
    
    .auth-footer { 
        margin-top: 25px; 
        border-top: 1px solid #e2e8f0; 
        padding-top: 20px; 
        text-align: center;
    }
    
    .back-link { 
        color: #004a99; 
        text-decoration: none; 
        font-size: 0.9rem; 
        font-weight: 600; 
    }

    .back-link:hover {
        text-decoration: underline;
    }
    
    .grid-inputs {
        display: grid; 
        grid-template-columns: 1fr 1fr; 
        gap: 15px;
    }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <img src="{{ asset('images/ub_logo.png') }}" alt="UB Logo" class="auth-logo">
            <h2 class="auth-title">Staff Registration</h2>
            <p class="auth-subtitle">University of Botswana Teaching Assistant System</p>
        </div>

        <div class="auth-body">
            @if ($errors->any())
                <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf 
                
                <div class="input-group">
                    <label>Staff ID Number</label>
                    <input type="text" name="staff_id" id="staff_id_input" class="form-control" 
                           placeholder="e.g. 202600001" value="{{ old('staff_id') }}" required autofocus>
                </div>

                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" 
                           placeholder="Enter full name" value="{{ old('name') }}" required>
                </div>

                <div class="input-group">
                    <label>UB Email Address</label>
                    <input type="email" name="email" id="email_display" class="form-control" 
                           style="background-color: #f1f5f9;" placeholder="ID@ub.ac.bw" required>
                </div>

                <div class="input-group">
                    <label>Role</label>
                    <select name="role" class="form-control" required>
                        <option value="TA">Teaching Assistant (TA)</option>
                        <option value="Demo">Demonstrator</option>
                        <option value="Admin">Administrator</option>
                    </select>
                </div>

                <div class="grid-inputs">
                    <div class="input-group">
                        <label>Max Weekly Hours</label>
                        <input type="number" name="max_hours" class="form-control" value="20" required>
                    </div>
                    <div class="input-group">
                        <label>CS Hours (Initial)</label>
                        <input type="number" name="cs_hours_completed" class="form-control" value="0">
                    </div>
                </div>

                <div class="input-group">
                    <label>ICT Hours (Initial)</label>
                    <input type="number" name="ict_hours_completed" class="form-control" value="0">
                </div>

                <button type="submit" class="btn-confirm">Register Staff Member</button>
            </form>
            
            <div class="auth-footer">
                <a href="{{ route('admin.dashboard') }}" class="back-link">← Return to Dashboard</a>
            </div>
        </div>
    </div>
</div>

<script>
    const idInput = document.getElementById('staff_id_input');
    const emailInput = document.getElementById('email_display');

    if(idInput && emailInput) {
        idInput.addEventListener('input', function() {
            let id = this.value.trim();
            // Automatically generates the UB email based on Staff ID
            emailInput.value = id ? id + "@ub.ac.bw" : "";
        });
    }
</script>
@endsection