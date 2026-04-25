@extends('layouts.app')

@section('content')
<div class="portal-container">
    <main class="portal-main">
        <div class="nav-header">
            <a href="{{ route('dashboard') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <div class="form-card">
            <div class="institutional-header">
                <img src="{{ asset('images/ub_logo.png') }}" alt="University of Botswana Logo">
                <h4>ICT Availability</h4>
                <p class="user-id-label">Logged in as: {{ Auth::user()->student_id ?? Auth::user()->id }}</p>
            </div>

            {{-- Updated route to availability.update --}}
            <form action="{{ route('availability.update') }}" method="POST" id="availabilityForm">
                @csrf
                
                <label class="form-label d-block text-center mb-2">Select Day</label>
                <div class="day-selector">
                    @foreach(['Monday' => 'Mon', 'Tuesday' => 'Tue', 'Wednesday' => 'Wed', 'Thursday' => 'Thu', 'Friday' => 'Fri'] as $full => $short)
                        <div class="day-option">
                            <input type="radio" id="day_{{ $short }}" name="day" value="{{ $full }}" class="d-none" required>
                            <label for="day_{{ $short }}" class="day-btn">{{ $short }}</label>
                        </div>
                    @endforeach
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label">From:</label>
                        <input type="time" name="start_time" class="form-control" required>
                    </div>
                    <div class="col">
                        <label class="form-label">Until:</label>
                        <input type="time" name="end_time" class="form-control" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Slot Type</label>
                    <select name="type" class="form-control" required>
                        <option value="ICT Lab">ICT Lab</option>
                        <option value="CS Lab">CS Lab</option>
                        <option value="Tutorial">Tutorial</option>
                        <option value="Office Hours">Office Hours</option>
                    </select>
                </div>

                <button type="submit" class="btn-ub">Update ICT Slots</button>
            </form>
        </div>
    </main>
</div>

<style>
    :root { 
        --ub-blue: #004a99; 
        --ub-yellow: #ffcc00;
        --ub-light: #f4f7f9; 
        --ub-border: #dbe4ed; 
        --white: #ffffff;
    }

    .portal-container { 
        padding: 40px 20px; 
        font-family: 'Segoe UI', sans-serif; 
        background: var(--ub-light); 
        min-height: 100vh; 
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }
    
    .portal-main { width: 100%; max-width: 550px; }

    .nav-header { margin-bottom: 20px; }
    .back-link {
        color: var(--ub-blue);
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-card {
        background: var(--white);
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        border: 1px solid var(--ub-border);
    }
    .institutional-header { text-align: center; margin-bottom: 30px; }
    .institutional-header img { max-height: 70px; margin-bottom: 15px; }
    .institutional-header h4 { color: black; font-weight: 800; font-size: 1.5rem; }

    /* Updated Day Selector Styles to handle Radio inputs */
    .day-selector { display: flex; gap: 8px; justify-content: center; margin-bottom: 25px; }
    .day-option { flex: 1; }
    .day-btn {
        display: block;
        text-align: center;
        padding: 12px 0;
        border: 1px solid var(--ub-border);
        border-radius: 10px;
        background: white;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        font-size: 0.9rem;
    }

    /* Logic to highlight selected radio button label */
    input[type="radio"]:checked + .day-btn {
        background: var(--ub-blue);
        color: white;
        border-color: var(--ub-blue);
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid var(--ub-border);
        border-radius: 8px;
    }
    .btn-ub {
        width: 100%;
        background: var(--ub-blue);
        color: white;
        border: none;
        padding: 15px;
        border-radius: 10px;
        font-weight: bold;
        cursor: pointer;
    }
    
    .row { display: flex; gap: 15px; }
    .col { flex: 1; }
    .d-none { display: none; }
</style>
@endsection