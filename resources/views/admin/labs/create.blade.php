<style>
    :root {
        --ub-main-blue: #004a99;
        --ub-yellow: #ffcc00;
        --white: #ffffff;
        --off-white: #f4f7f9;
        --border: #e2e8f0;
        --font-serif: "Times New Roman", Times, serif;
    }
    body {
        background: var(--off-white);
    }
    .form-container {
        max-width: 600px;
        margin: 50px auto;
        padding: 36px 32px 28px 32px;
        border-radius: 14px;
        background: var(--white);
        box-shadow: 0 6px 32px rgba(0,0,0,0.10);
        border-top: 6px solid var(--ub-main-blue);
    }
    .institutional-header {
        text-align: center;
        margin-bottom: 28px;
    }
    .institutional-header img {
        max-height: 80px;
        margin-bottom: 10px;
    }
    .institutional-header h4 {
        color: var(--ub-main-blue);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 1.3rem;
        margin-bottom: 0;
    }
    .institutional-header div {
        height: 3px;
        background: var(--ub-yellow);
        width: 60px;
        margin: 12px auto 0 auto;
        border-radius: 2px;
    }
    .form-label {
        font-weight: 700;
        color: var(--ub-main-blue);
        margin-bottom: 6px;
        letter-spacing: 0.5px;
    }
    .form-control {
        width: 100%;
        padding: 11px 13px;
        border: 1.5px solid var(--border);
        border-radius: 6px;
        font-size: 1rem;
        font-family: var(--font-serif);
        background: var(--off-white);
        transition: border-color 0.2s, box-shadow 0.2s;
        margin-bottom: 2px;
    }
    .form-control:focus {
        border-color: var(--ub-main-blue);
        outline: none;
        box-shadow: 0 0 0 2px var(--ub-yellow, #ffcc00, 0.2);
    }
    .mb-3 {
        margin-bottom: 20px !important;
    }
    .row {
        display: flex;
        gap: 18px;
    }
    .col-md-6 {
        flex: 1 1 0;
    }
    .btn-ub {
        background: var(--ub-main-blue);
        color: var(--white);
        border: none;
        padding: 13px 0;
        border-radius: 5px;
        font-weight: bold;
        font-size: 1.08rem;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        transition: background 0.2s, box-shadow 0.2s;
        margin-top: 10px;
    }
    .btn-ub:hover, .btn-ub:focus {
        background: #003366;
        color: var(--ub-yellow);
        box-shadow: 0 4px 16px rgba(0,0,0,0.13);
    }
</style>

<div class="form-container">
    <div class="institutional-header">
        <img src="{{ asset('images/ub_logo.png') }}" alt="University of Botswana Logo">
        <h4>Lab Session Registration</h4>
        <div style="height: 2px; background: #003366; width: 50px; margin: 10px auto;"></div>
    </div>

    <form action="{{ route('lab-sessions.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Module Code</label>
            <input type="text" name="module_code" class="form-control" required placeholder="e.g., CSI141">
        </div>

        <div class="mb-3">
            <label class="form-label">Session Type</label>
            <select name="type" class="form-control" required>
                <option value="CS">Computer Science (CS)</option>
                <option value="ICT">Information Technology (ICT)</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Day of the Week</label>
            <select name="day" class="form-control" required>
                <option value="Monday">Monday</option>
                <option value="Tuesday">Tuesday</option>
                <option value="Wednesday">Wednesday</option>
                <option value="Thursday">Thursday</option>
                <option value="Friday">Friday</option>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Start Time</label>
                <input type="time" name="start_time" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">End Time</label>
                <input type="time" name="end_time" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Venue (Lab Room)</label>
            <input type="text" name="location" class="form-control" required placeholder="e.g., Lab 102">
        </div>

        <div class="mb-3">
            <label class="form-label">Academic Session</label>
            <select name="academic_session_id" class="form-control" required>
                @foreach($academicSessions as $session)
                    <option value="{{ $session->id }}">{{ $session->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-ub w-100 py-2 mt-3">Save Lab Session</button>
    </form>
</div>