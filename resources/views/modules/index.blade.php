<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Module Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div style="max-width: 900px; margin: auto;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Assigned Modules</h2>
        <a href="{{ route('modules.create') }}" 
           style="background: #007bff; color: white; padding: 10px 15px; border-radius: 6px; text-decoration: none; font-weight: bold;">
           + Add New Module
        </a>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    <table class="module-table">
        <thead>
            <tr>
                <th>Module Code</th>
                <th>Module Name</th>
                <th>Assigned TA/Staff</th>
                <th>Role</th>
                <th>Date Added</th>
            </tr>
        </thead>
        <tbody>
            @foreach($modules as $module)
                <tr>
                    <td><strong>{{ $module->module_code }}</strong></td>
                    <td>{{ $module->module_name }}</td>
                    <td>{{ $module->user->name ?? 'Unassigned' }}</td>
                    <td>{{ $module->user->role ?? 'N/A' }}</td>
                    <td>{{ $module->created_at->format('d M, Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>