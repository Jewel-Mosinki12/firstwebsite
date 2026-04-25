<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Work Schedule | TA System</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="schedule-container">
    
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <header class="header">
        <h2>Personal Work Schedule</h2>
        <div>
            <span style="color: #7f8c8d; font-weight: bold;">Staff ID: #1</span>
            <a href="{{ route('leave.create') }}" class="btn-leave">Request Leave</a>
        </div>
    </header>

    <table class="module-table">
        <thead>
            <tr>
                <th>Module Name</th>
                <th>Category</th>
                <th>Role</th>
                <th>Hours</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assignments as $assignment)
            <tr>
                <td style="font-weight: 500;">
                    {{ $assignment->module->module_name ?? 'Module Not Found' }}
                </td>
                <td>
                    <span class="badge {{ ($assignment->module->type ?? '') == 'CS' ? 'badge-cs' : 'badge-ict' }}">
                        {{ $assignment->module->type ?? 'General' }}
                    </span>
                </td>
                <td style="color: #7f8c8d; font-style: italic;">
                    {{ $assignment->role ?? 'Assigned Staff' }}
                </td>
                <td class="hours-text">
                    {{ $assignment->hours ?? 0 }} hrs
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 40px; color: #999;">
                    No modules currently assigned to your profile.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>