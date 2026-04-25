<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicSession;

class AcademicSessionController extends Controller
{
    public function store(Request $request)
{
    // 1. Validate only the fields present in the form
    $validated = $request->validate([
        'semester_part' => 'required|string',
        'start_date'    => 'required|date',
        'end_date'      => 'required|date|after:start_date',
    ]);

    // 2. Extract the year from the start_date input
    $year = date('Y', strtotime($request->start_date));

    // 3. Combine them to create the session name (e.g., "Semester 1 - 2026")
    $fullName = $request->semester_part . ' - ' . $year;

    // 4. Save to database
    \App\Models\AcademicSession::create([
        'name'       => $fullName,
        'start_date' => $validated['start_date'],
        'end_date'   => $validated['end_date'],
        'is_active'  => 1,
    ]);

    return redirect()->back()->with('success', "Session $fullName created successfully!");
}
}