<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Module</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="form-container">
    <h2>Assign a New Module</h2>

    <form action="{{ route('modules.store') }}" method="POST">
        @csrf 

        <div class="form-group">
            <label for="module_name">Module Name:</label>
            <input type="text" id="module_name" name="module_name" placeholder="e.g. Database Systems" required>
        </div>

        <div class="form-group">
            <label for="module_code">Module Code:</label>
            <input type="text" id="module_code" name="module_code" placeholder="e.g. CSI481" required>
        </div>

        <div class="form-group">
            <label for="user_id">Assign to TA/Demonstrator:</label>
            <select id="user_id" name="user_id" required>
                <option value="">-- Select a Staff Member --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})</option>
                @endforeach
            </select>
        </div>

        <button type="submit">Save Module</button>
    </form>
</div>

</body>
</html>