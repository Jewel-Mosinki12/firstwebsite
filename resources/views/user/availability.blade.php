<!DOCTYPE html>
<html>
<head>
    <title>ICT Availability</title>
    <style>
        body { background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; font-family: 'Segoe UI', sans-serif; }
        .card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 450px; text-align: center; }
        .ub-logo { width: 80px; margin-bottom: 10px; }
        .day-container { display: flex; gap: 8px; justify-content: center; margin: 20px 0; }
        
        /* Base button style */
        .day-btn { padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer; transition: 0.3s; background: white; font-weight: bold; flex: 1; }
        
        /* Active highlight style */
        .active-day { background: #004a99 !important; color: white !important; border-color: #004a99; box-shadow: 0 4px 10px rgba(0, 74, 153, 0.3); }
        
        .time-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; text-align: left; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        label { font-size: 0.8em; font-weight: bold; color: #555; }
        .btn-submit { width: 100%; padding: 15px; background: #004a99; color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 1em; }
    </style>
</head>
<body>

<div class="card">
    <img src="{{ asset('images/ub_logo.png') }}" alt="UB Logo" class="ub-logo">
    <h2>ICT Availability</h2>
    <p>Logged in as: {{ Auth::user()->staff_id }}</p>

    <form action="{{ route('user.availability.store') }}" method="POST">
        @csrf
        <div class="day-container">
            @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri'] as $day)
                <label style="flex:1;">
                    <input type="checkbox" name="days[]" value="{{ $day }}" style="display:none;" id="check_{{ $day }}" onclick="toggleHighlight('{{ $day }}')">
                    <div class="day-btn" id="btn_{{ $day }}">{{ $day }}</div>
                </label>
            @endforeach
        </div>

        <div class="time-row">
            <div><label>From:</label><input type="time" name="start_time" required></div>
            <div><label>Until:</label><input type="time" name="end_time" required></div>
        </div>

        <div style="text-align:left; margin-bottom: 20px;">
            <label>Slot Type</label>
            <select name="type" required>
                <option value="ICT Lab">ICT Lab</option>
                <option value="Tutorial">Tutorial</option>
            </select>
        </div>

        <button type="submit" class="btn-submit">Update ICT Slots</button>
    </form>
</div>

<script>
    /**
     * Toggles the visual 'active' state for multi-day selection.
     * Matches the 'days[]' array logic in your UserController.
     */
    function toggleHighlight(day) {
        const checkbox = document.getElementById('check_' + day);
        const button = document.getElementById('btn_' + day);
        
        if (checkbox.checked) {
            button.classList.add('active-day');
        } else {
            button.classList.remove('active-day');
        }
    }
</script>

</body>
</html>