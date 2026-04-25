<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UB - Add Module</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="header">
    <h1>University of Botswana | Admin</h1>
</div>

<div class="container">
    <h2>Add New Course Module</h2>
    <form action="/save-module" method="POST">
        @csrf
        <div class="form-group">
            <label>Module Code (e.g., CSI141)</label>
            <input type="text" name="code" required>
        </div>

        <div class="form-group">
            <label>Module Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Category</label>
            <select name="category">
                <option value="CS">Computer Science (CS)</option>
                <option value="ICT">ICT</option>
            </select>
        </div>

        <div class="form-group">
            <label>Duration (Hours)</label>
            <input type="number" name="hours" value="2" required>
        </div>

        <button type="submit" class="btn-submit">Add Module to System</button>
    </form>
</div>

</body>
</html>