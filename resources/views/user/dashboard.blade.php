@extends('layouts.app')

@section('content')
<div class="portal-container">
    <header class="portal-header">
        <div class="header-left">
            <div class="brand-text">
                <h1>Computer Science & ICT</h1>
                <p>TA / Demonstrator Portal</p>
            </div>
        </div>
        <div class="header-right">
            <div class="user-meta">
                <span class="user-badge">Welcome, {{ Auth::user()->name }}</span>
                <span class="role-label">{{ strtoupper(Auth::user()->role) }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn">LOGOUT</button>
            </form>
        </div>
    </header>

    <div class="portal-grid">
        <main class="portal-main">
            <section class="metrics-grid">
                <div class="metric-card">
                    <h3>Assigned Duties</h3>
                    <p class="number">{{ $assignments->count() }}</p>
                </div>
                <div class="metric-card">
                    <h3>Pending Leaves</h3>
                    <p class="number">{{ $leaves->where('status', 'pending')->count() }}</p>
                </div>
                <div class="metric-card highlight">
                    <h3>Notifications</h3>
                    <p class="number">{{ $leaves->whereIn('status', ['approved', 'rejected'])->count() }}</p>
                </div>
            </section>

            <section class="user-card schedule-card">
                <div class="card-header">
                    <h2>Current Assignment Registry</h2>
                    <span class="status-tag">Fixed by Admin</span>
                </div>
                <div class="table-responsive">
                    <table class="styled-table">
                        <thead>
                            <tr>
                                <th>Module Code</th>
                                <th>Day</th>
                                <th>Time Slot</th>
                                <th>Venue</th>
                                <th>Category</th>
                                <th>Duration (Hrs)</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
    @forelse($assignments as $assignment)
        <tr>
            <td><strong>{{ $assignment->module_code }}</strong></td>
            <td>{{ $assignment->day_of_week ?? ($assignment->labSession->day ?? 'N/A') }}</td>
            <td>
                {{ $assignment->start_time ?? ($assignment->labSession->start_time ?? 'N/A') }}
                -
                {{ $assignment->end_time ?? ($assignment->labSession->end_time ?? 'N/A') }}
            </td>
            <td>{{ $assignment->venue ?? ($assignment->labSession->location ?? 'N/A') }}</td>
            <td>{{ $assignment->category }}</td>
            <td>{{ $assignment->duration }} hrs</td>
            <td>
                <span class="badge bg-success">LIVE</span>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center">No official assignments published yet.</td>
        </tr>
    @endforelse
</tbody>
                    </table>
                </div>
            </section>

            <section class="user-card">
                <div class="card-header">
                    <h2>Leave Request Status</h2>
                    <span class="status-tag">Updated by Admin</span>
                </div>
                <div class="table-responsive">
                    <table class="styled-table">
                        <thead>
                            <tr>
                                <th>Period</th>
                                <th>Reason</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leaves as $leave)
                                <tr>
                                    <td>
                                        {{ \Carbon\Carbon::parse($leave->start_date)->format('d M Y') }}
                                        -
                                        {{ \Carbon\Carbon::parse($leave->end_date)->format('d M Y') }}
                                    </td>
                                    <td>{{ $leave->reason }}</td>
                                    <td>
                                        <span class="badge {{ strtolower($leave->status) === 'approved' ? 'bg-success' : (strtolower($leave->status) === 'rejected' ? 'bg-danger' : 'bg-warning') }}">
                                            {{ strtoupper($leave->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No leave requests submitted yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</div>

<style>
    /* CSS Root Variables & Base Portal Layout */
    :root { 
        --ub-blue: #004a99; 
        --ub-light: #f4f7f9; 
        --ub-border: #dbe4ed; 
        --ub-red: #dc3545;
        --ub-orange: #ffc107;
        --ub-green: #28a745;
    }
    
    .portal-container { padding: 20px; font-family: 'Segoe UI', Tahoma, sans-serif; background: var(--ub-light); min-height: 100vh; }
    
    /* Header & Branding Styles */
    .portal-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid var(--ub-blue); padding-bottom: 15px; margin-bottom: 25px; }
    .brand-text h1 { color: var(--ub-blue); margin: 0; font-size: 1.5rem; }
    
    .header-right { display: flex; align-items: center; gap: 20px; }
    .user-meta { display: flex; flex-direction: column; text-align: right; }
    .user-badge { font-weight: bold; color: #333; font-size: 0.95rem; }
    .role-label { font-size: 0.7rem; color: var(--ub-blue); font-weight: bold; letter-spacing: 0.5px; }

    /* Logout Button Styling */
    .logout-btn { 
        background: var(--ub-red); 
        color: white; 
        border: none; 
        padding: 8px 16px; 
        border-radius: 4px; 
        font-size: 0.8rem; 
        font-weight: 800; 
        cursor: pointer; 
        transition: all 0.3s ease; 
        text-transform: uppercase; 
    }
    .logout-btn:hover { background: #a71d2a; transform: translateY(-1px); }

    /* Main Grid & Metric Styles */
    .portal-grid { display: grid; grid-template-columns: 1fr; gap: 25px; }
    .metrics-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 25px; }
    .metric-card { background: white; padding: 20px; border-radius: 8px; border: 1px solid var(--ub-border); text-align: center; }
    .metric-card .number { font-size: 2rem; font-weight: bold; color: var(--ub-blue); margin: 5px 0 0; }
    .metric-card.highlight { border-left: 5px solid #ffcc00; }

    /* Card & Table Styles */
    .user-card { background: white; padding: 20px; border-radius: 8px; border: 1px solid var(--ub-border); margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
    .status-tag { background: #e8f4fd; color: var(--ub-blue); padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; }
    
    .styled-table { width: 100%; border-collapse: collapse; }
    .styled-table th { text-align: left; padding: 12px; background: #f8fafc; border-bottom: 2px solid var(--ub-border); }
    .styled-table td { padding: 12px; border-bottom: 1px solid #f1f5f9; }
    
    /* Badges */
    .badge { padding: 5px 10px; border-radius: 4px; font-size: 0.8rem; color: white; }
    .bg-warning { background-color: var(--ub-orange); color: #212529; }
    .bg-success { background-color: var(--ub-green); }
    .bg-danger { background-color: var(--ub-red); }
    .text-center { text-align: center; }
</style>
@endsection