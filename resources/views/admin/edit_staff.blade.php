@extends('layouts.app')

@section('content')
<style>
    .auth-wrapper { display: flex; justify-content: center; align-items: center; min-height: 90vh; background: #f8fafc; padding: 20px; }
    .auth-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
    .auth-header { text-align: center; margin-bottom: 30px; }
    .auth-logo { height: 80px; margin-bottom: 15px; }
    .auth-title { color: #004a99; font-weight: 800; margin-bottom: 5px; font-size: 1.5rem; }
    .input-group { text-align: left; margin-bottom: 18px; }
    .input-group label { display: block; font-weight: 600; margin-bottom: 8px; color: #1e293b; font-size: 0.9rem; }
    .form-control { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; }
    .form-control:focus { outline: none; border-color: #004a99; box-shadow: 0 0 0 3px rgba(0, 74, 153, 0.1); }
    .btn-confirm { width: 100%; background: #004a99; color: white; padding: 14px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 10px; }
    .btn-confirm:hover { background: #003366; }
    .grid-inputs { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
    .back-link { display: block; text-align: center; margin-top: 20px; color: #64748b; text-decoration: none; font-size: 0.9rem; }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <img src="{{ asset('images/ub_logo.png') }}" alt="UB Logo" class="auth-logo">
            <h2 class="auth-title">Edit Staff Member</h2>
            <p style="color: #64748b;">Update details for: <strong>{{ $user->staff_id }}</strong></p>
        </div>

        <form action="{{ route('staff.update', ['id' => $user->staff_id]) }}" method="POST">
    @csrf
    @method('PUT') 
    
    

            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                       value="{{ old('name', $user->name) }}" required>
                @error('name') <span style="color:red; font-size:0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="input-group">
                <label>Departmental Role</label>
                <select name="role" class="form-control" required>
                    <option value="TA" {{ $user->role == 'TA' ? 'selected' : '' }}>Teaching Assistant (TA)</option>
                    <option value="Demo" {{ $user->role == 'Demo' ? 'selected' : '' }}>Demonstrator</option>
                    <option value="Admin" {{ $user->role == 'Admin' ? 'selected' : '' }}>Administrator</option>
                </select>
            </div>

            <div class="grid-inputs">
                <div class="input-group">
                    <label>Max Weekly Hours</label>
                    <input type="number" name="max_hours" class="form-control" 
                           value="{{ old('max_hours', $user->max_hours) }}" required>
                </div>
                <div class="input-group">
                    <label>CS Hours Done</label>
                    <input type="number" name="cs_hours_completed" class="form-control" 
                           value="{{ old('cs_hours_completed', $user->cs_hours_completed) }}">
                </div>
            </div>

            <div class="input-group">
                <label>ICT Hours Done</label>
                <input type="number" name="ict_hours_completed" class="form-control" 
                       value="{{ old('ict_hours_completed', $user->ict_hours_completed) }}">
            </div>

            <button type="submit" class="btn-confirm">Save Changes</button>
            <a href="{{ route('admin.dashboard') }}" class="back-link">Cancel and Return</a>
        </form>
    </div>
</div>
@endsection