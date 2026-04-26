<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | UB TA Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --ub-main-blue: #004a99;
            --ub-yellow: #ffcc00;
            --white: #ffffff;
            --off-white: #f4f7f9;
            --border: #e2e8f0;
            --app-font: "Segoe UI", Tahoma, Arial, sans-serif;
        }

        body, html { margin: 0; padding: 0; height: 100%; font-family: var(--app-font); background: var(--off-white); }
        .ub-full-wrapper { display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .ub-sidebar { width: 260px; background: var(--ub-main-blue); color: white; display: flex; flex-direction: column; position: fixed; height: 100vh; z-index: 100; }
        .logo-area { padding: 40px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .logo-area img { width: 120px; }
        .nav-links { padding: 20px 0; flex-grow: 1; }
        .nav-item { display: block; padding: 18px 25px; color: white; text-decoration: none; font-size: 1.1rem; transition: 0.2s; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.1); color: var(--ub-yellow); border-left: 6px solid var(--ub-yellow); }
        
        /* Main Content */
        .ub-main-content { margin-left: 260px; flex-grow: 1; padding: 40px; }
        .header-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; border-bottom: 2px solid var(--ub-main-blue); padding-bottom: 20px; }
        .header-top h1 { margin: 0; color: var(--ub-main-blue); font-size: 2.2rem; }
        
        /* Alerts */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid; }
        .alert-success { background: #d4edda; color: #155724; border-color: #28a745; }
        .alert-danger { background: #f8d7da; color: #721c24; border-color: #dc3545; }

        /* Stats */
        .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center; border-top: 4px solid var(--ub-main-blue); }
        .stat-card h3 { font-size: 0.9rem; color: #666; text-transform: uppercase; margin: 0; }
        .stat-card .num { font-size: 2.5rem; font-weight: bold; color: var(--ub-main-blue); margin: 10px 0; }
        
        /* UI Components */
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .card h2 { color: var(--ub-main-blue); font-size: 1.4rem; margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px; }
        
        .btn-primary { background: var(--ub-main-blue); color: white; border: none; padding: 12px 25px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 1rem; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary:hover { background: #003366; }

        .dashboard-grid { display: grid; grid-template-columns: 350px 1fr; gap: 30px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { text-align: left; background: #f8f9fa; padding: 12px; border-bottom: 2px solid #dee2e6; color: var(--ub-main-blue); }
        td { padding: 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
        .badge.draft { background: #fff3cd; color: #856404; }
        .badge.live { background: #d4edda; color: #155724; }
        .badge.admin { background: #e0e7ff; color: #4338ca; }

        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select, input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-family: var(--app-font); box-sizing: border-box; }
    </style>
</head>
<body>

<div class="ub-full-wrapper">
    <aside class="ub-sidebar">
        <div class="logo-area">
            <img src="{{ asset('images/ub_logo.png') }}" alt="UB Logo">
        </div>
        <nav class="nav-links">
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">Admin Dashboard</a>
            <a href="{{ route('admin.leaves') }}" class="nav-item {{ Request::is('admin/leaves') ? 'active' : '' }}">Manage Leaves</a>
            <a href="{{ route('register') }}" class="nav-item {{ Request::is('register') ? 'active' : '' }}">Register Staff</a>
            <li class="nav-item">
<a class="nav-link {{ request()->routeIs('lab-sessions.create') ? 'active' : '' }}" 
   href="{{ route('lab-sessions.create') }}" 
   style="color: white !important;">
    <i class="fas fa-flask mr-2" style="color: white;"></i> 
    <span style="color: white;">Add Lab Session</span>
</a>
</li>
            
            <div style="margin-top: 50px;"></div>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
            <a href="#" class="nav-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: #fca5a5;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>

    <main class="ub-main-content">
        @if(session('success') || session('status'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') ?? session('status') }}
            </div>
        @endif

        <header class="header-top">
            <div>
                <h1>TA Management System</h1>
                <p>University of Botswana | Department of Computer Science & ICT</p>
            </div>
            <div style="text-align: right;">
                <strong>Administrator</strong><br>
                <small style="color: var(--ub-main-blue);">System Control</small>
            </div>
        </header>

        <section class="stats-row">
            <div class="stat-card"><h3>Personnel</h3><div class="num">{{ $staffCount }}</div></div>
            <div class="stat-card"><h3>Modules</h3><div class="num">{{ $moduleCount }}</div></div>
            <div class="stat-card"><h3>Confirmed</h3><div class="num">{{ $assignmentCount }}</div></div>
            <div class="stat-card"><h3>Suggestions</h3><div class="num">{{ $assignments->where('status', 'Draft')->count() }}</div></div>
        </section>

        <div class="card" style="border-left: 8px solid var(--ub-yellow);">
            <h2>Personnel Management</h2>
            <p style="color: #666; font-size: 0.9rem;">Manage staff constraints and departmental roles.</p>
            <table>
                <thead>
                    <tr>
                        <th>Staff ID</th>
                        <th>Full Name</th>
                        <th>Role</th>
                        <th>Max Hours</th>
                        <th>Actions</th> 
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td><strong>{{ $user->staff_id }}</strong></td>
                        <td>{{ $user->name }}</td>
                        <td>
                            <span class="badge {{ $user->role == 'Admin' ? 'admin' : ($user->role == 'TA' ? 'live' : 'draft') }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td>{{ $user->max_hours }}h/week</td>
                        <td>
                            <a href="{{ route('staff.edit', ['id' => $user->staff_id]) }}" 
                               style="background-color: #ffc107; color: #000; padding: 6px 15px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; font-weight: bold; border: 1px solid #e0a800;">
                               Edit
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card" style="border-left: 8px solid var(--ub-main-blue);">
            <h2>Academic Session Management</h2>
            <form action="{{ route('academic-sessions.store') }}" method="POST" style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #eee;">
                @csrf
                <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 15px; align-items: flex-end;">
                    <div class="form-group" style="margin:0;">
                        <label>Semester</label>
                        <select name="semester_part" required>
                            <option value="Semester 1">Semester 1</option>
                            <option value="Semester 2">Semester 2</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label>Start Date</label>
                        <input type="date" name="start_date" required>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label>End Date</label>
                        <input type="date" name="end_date" required>
                    </div>
                    <button type="submit" class="btn-primary">Save Session</button>
                </div>
            </form>

            <form action="{{ route('admin.generate') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 12px;">
                    <label>Select Academic Session</label>
                    <select name="academic_session_id" required>
                        <option value="">Choose session</option>
                        @foreach($sessions as $session)
                            <option value="{{ $session->id }}">{{ $session->name ?? ('Session #' . $session->id) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-primary" style="background: #28a745;">
                    <i class="fas fa-rocket"></i> Generate Automated ICT Schedule
                </button>
            </form>
        </div>

        <div class="dashboard-grid">
            <div class="card">
                <h2>Manual Override</h2>
                <form action="{{ route('assignments.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Staff Member</label>
                        <select name="user_id" required>
                            @foreach($users as $user)
                                <option value="{{ $user->staff_id }}">{{ $user->name }} ({{ $user->staff_id }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">Confirm Allocation</button>
                </form>
            </div>

            <div class="card">
                <h2>Current Assignment Registry</h2>

                <div style="margin-bottom: 20px; display: flex; flex-direction: column; gap: 10px;">
                    <form action="{{ route('assignments.publish') }}" method="POST">
    @csrf
    <button type="submit" class="btn-primary" style="background: #28a745;">
        <i class="fas fa-paper-plane"></i> Publish Assignments 
    </button>
</form>

                    @if($overloadedStaff->count() > 0)
                        <div style="background: #fff5f5; border-left: 5px solid #e53e3e; padding: 12px; color: #c53030; font-size: 0.9rem;">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Time Limit Warning:</strong> 
                            Staff exceeding limits: 
                            @foreach($overloadedStaff as $staff)
                                <strong>{{ $staff->name }}</strong>{{ !$loop->last ? ',' : '' }}
                            @endforeach
                        </div>
                    @endif
                </div>

               <table class="table">
    <thead>
        <tr>
            <th>Staff</th>
            <th>Module</th>
            <th>Day</th> <th>Time Slot</th>
            <th>Venue</th> <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
                    <tbody>
                       @foreach($assignments as $assignment)
<tr>
    <td>{{ $assignment->user->name ?? 'Unknown Staff' }}</td>
    <td>{{ $assignment->module_code }}</td>
    <td>{{ $assignment->day_of_week ?? ($assignment->labSession->day ?? 'N/A') }}</td>
    
    <td>{{ $assignment->start_time ?? ($assignment->labSession->start_time ?? '') }} - {{ $assignment->end_time ?? ($assignment->labSession->end_time ?? '') }}</td>
    
    <td>{{ $assignment->venue ?? ($assignment->labSession->location ?? 'No Venue') }}</td>
    
    <td>
        <span class="badge {{ $assignment->is_draft ? 'bg-warning' : 'bg-success' }}">
            {{ $assignment->status }}
        </span>
    </td>
    <td>
        <form action="{{ route('assignments.destroy', $assignment->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm text-danger"><i class="fas fa-trash"></i></button>
        </form>
    </td>
</tr>
@endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>