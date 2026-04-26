@extends('layouts.app')

@section('content')
<div class="dashboard-content-wrapper">
    <div class="panel-header">
        <div class="header-nav">
            <a href="{{ route('admin.dashboard') }}" class="back-link">← Back to Dashboard</a>
        </div>
        <h1>Review Pending Requests</h1>
        <p class="subtitle">University of Botswana • Leave Management Portal</p>
    </div>

    <div class="table-card">
        <table class="ub-table">
            <thead>
                <tr>
                    <th>Staff Name</th>
                    <th>Leave Period</th>
                    <th>Reason</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaves as $leave)
                    <tr>
                        <td><strong>{{ $leave->user->name }}</strong></td>
                        <td>
                            {{ \Carbon\Carbon::parse($leave->start_date)->format('d M, Y') }}
                            -
                            {{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}
                        </td>
                        <td>{{ $leave->reason }}</td>
                        <td class="text-right">
                            <form action="{{ route('leave.approve', $leave->id) }}" method="POST" style="display:inline;">
                                @csrf <button type="submit" class="btn-approve">Approve</button>
                            </form>
                            
                            <form action="{{ route('leave.reject', $leave->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-reject">Reject</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-row">
                            No pending leave requests found at this time.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    :root {
        --ub-blue: #004a99;
        --ub-red: #e74c3c;
        --ub-green: #27ae60;
        --ub-light-bg: #f4f7f9;
        --border-color: #dbe4ed;
    }

    .dashboard-content-wrapper {
        padding: 40px;
        background-color: var(--ub-light-bg);
        min-height: 90vh;
        font-family: "Segoe UI", Tahoma, Arial, sans-serif;
    }

    .panel-header {
        margin-bottom: 30px;
    }

    .back-link {
        text-decoration: none;
        color: var(--ub-blue);
        font-weight: 700;
        font-size: 0.9rem;
        transition: color 0.2s;
    }

    .back-link:hover {
        color: #003366;
    }

    .panel-header h1 {
        color: #1e293b;
        margin: 10px 0 0;
        font-size: 1.85rem;
        font-weight: 800;
    }

    .subtitle {
        color: #64748b;
        font-weight: 500;
        margin-top: 5px;
    }

    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        border: 1px solid var(--border-color);
        overflow: hidden;
    }

    .ub-table {
        width: 100%;
        border-collapse: collapse;
    }

    .ub-table th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        padding: 16px 24px;
        border-bottom: 2px solid var(--border-color);
        text-align: left;
    }

    .ub-table td {
        padding: 20px 24px;
        color: #334155;
        border-bottom: 1px solid var(--border-color);
    }

    .ub-table tr:hover {
        background-color: #f1f5f9;
    }

    .text-right { text-align: right; }

    .btn-approve, .btn-reject {
        padding: 10px 18px;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-left: 10px;
    }

    .btn-approve {
        background-color: var(--ub-green);
        color: white;
    }

    .btn-approve:hover {
        background-color: #219150;
        transform: translateY(-1px);
    }

    .btn-reject {
        background-color: #fef2f2;
        color: var(--ub-red);
        border: 1px solid #fee2e2;
    }

    .btn-reject:hover {
        background-color: var(--ub-red);
        color: white;
    }

    .empty-row {
        text-align: center;
        padding: 60px !important;
        color: #94a3b8;
        font-style: italic;
    }
</style>
@endsection