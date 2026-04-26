@extends('layouts.app')

@section('content')
<div class="leave-portal">
    {{-- Top Branding Header --}}
    <header class="form-branding">
        <div class="branding-content">
            <img src="{{ asset('images/ub_logo.png') }}" alt="UB Logo" class="form-logo">
            <div class="branding-text">
                <h1>University of Botswana</h1>
                <p>Department of Computer Science & ICT</p>
            </div>
        </div>
        <div class="form-badge">
            <span>Official Leave Application</span>
        </div>
    </header>

    <div class="portal-grid">
        {{-- Left Column: Application Form --}}
        <section class="card application-section">
            <h2 class="card-title">New Leave Request</h2>
            <p class="card-subtitle">Please provide details for your absence. Requests are sent to the Admin for review.</p>
            
            <form action="{{ route('leave.store') }}" method="POST" class="styled-form">
                @csrf
                <div class="form-group">
                    <label for="start_date">Start Date of Leave</label>
                    <input type="date" id="start_date" name="start_date" required min="{{ date('Y-m-d') }}">
                </div>

                <div class="form-group">
                    <label for="end_date">End Date of Leave</label>
                    <input type="date" id="end_date" name="end_date" required min="{{ date('Y-m-d') }}">
                </div>

                <div class="form-group">
                    <label for="reason">Justification / Reason</label>
                    <textarea id="reason" name="reason" rows="4" placeholder="Briefly explain the reason for your leave request..." required></textarea>
                </div>

                <button type="submit" class="btn-primary">Submit Application</button>
            </form>
        </section>

        {{-- Right Column: History --}}
        <section class="card history-section">
            <h2 class="card-title">Application Status & History</h2>
            <div class="history-list">
                @forelse($leaves as $leave)
                    <div class="history-item">
                        <div class="item-main">
                            <span class="date-label">
                                {{ \Carbon\Carbon::parse($leave->start_date)->format('D, d M Y') }}
                                -
                                {{ \Carbon\Carbon::parse($leave->end_date)->format('D, d M Y') }}
                            </span>
                            <p class="reason-text">{{ $leave->reason }}</p>
                        </div>
                        
                        <div class="item-status">
                            <span class="status-pill {{ strtolower($leave->status) }}">
                                {{ $leave->status }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <p>No previous leave applications recorded.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</div>

<style>
    /* Professional Layout */
    .leave-portal { max-width: 1100px; margin: 3rem auto; padding: 0 1.5rem; font-family: "Segoe UI", Tahoma, Arial, sans-serif; }
    .portal-grid { display: grid; grid-template-columns: 1fr 1.2fr; gap: 2.5rem; align-items: start; }

    /* Branding Header */
    .form-branding { 
        display: flex; justify-content: space-between; align-items: center; 
        padding-bottom: 1.5rem; margin-bottom: 2rem; border-bottom: 2px solid #004a99; 
    }
    .branding-content { display: flex; align-items: center; gap: 1.5rem; }
    .form-logo { height: 70px; width: auto; object-fit: contain; }
    .branding-text h1 { color: #004a99; margin: 0; font-size: 1.6rem; text-transform: uppercase; letter-spacing: 1px; }
    .branding-text p { color: #64748b; margin: 0; font-weight: 500; }
    .form-badge { background: #f1f5f9; padding: 8px 16px; border-radius: 6px; border: 1px solid #cbd5e1; }
    .form-badge span { font-size: 0.8rem; font-weight: 700; color: #475569; text-transform: uppercase; }

    /* Cards */
    .card { background: #ffffff; padding: 2rem; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05); }
    .card-title { font-size: 1.3rem; font-weight: 800; color: #1e293b; margin-top: 0; margin-bottom: 0.5rem; }
    .card-subtitle { font-size: 0.9rem; color: #64748b; margin-bottom: 2rem; }

    /* Form Styling */
    .form-group { margin-bottom: 1.5rem; }
    .form-group label { display: block; font-size: 0.85rem; font-weight: 700; color: #475569; margin-bottom: 0.5rem; text-transform: uppercase; }
    .form-group input, .form-group textarea { 
        width: 100%; padding: 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 1rem; 
        transition: all 0.2s ease; box-sizing: border-box;
    }
    .form-group input:focus, .form-group textarea:focus { border-color: #004a99; outline: none; box-shadow: 0 0 0 3px rgba(0, 74, 153, 0.1); }

    .btn-primary { 
        width: 100%; background: #004a99; color: white; padding: 14px; border: none; 
        border-radius: 8px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: background 0.3s;
    }
    .btn-primary:hover { background: #003366; }

    /* History Items */
    .history-list { display: flex; flex-direction: column; gap: 1rem; }
    .history-item { 
        display: flex; justify-content: space-between; align-items: center; 
        padding: 1.25rem; background: #f8fafc; border-radius: 10px; border: 1px solid #f1f5f9;
    }
    .date-label { font-weight: 800; color: #1e293b; font-size: 0.95rem; }
    .reason-text { font-size: 0.85rem; color: #64748b; margin: 4px 0 0 0; line-height: 1.4; }

    /* Status Pills */
    .status-pill { padding: 6px 14px; border-radius: 20px; font-size: 0.7rem; font-weight: 900; letter-spacing: 0.5px; text-transform: uppercase; border: 1px solid transparent; }
    .status-pill.pending { background: #fefce8; color: #854d0e; border-color: #fef08a; }
    .status-pill.approved { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
    .status-pill.rejected { background: #fef2f2; color: #991b1b; border-color: #fecaca; }
    .status-pill.declined { background: #fef2f2; color: #991b1b; border-color: #fecaca; }

    @media (max-width: 850px) { .portal-grid { grid-template-columns: 1fr; } }
</style>
@endsection