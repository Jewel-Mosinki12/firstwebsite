<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Assignment;
use App\Models\User;
use App\Models\AcademicSession;
use App\Models\LabSession; 
use App\Models\Availability;
use Illuminate\Support\Facades\DB;

class AllocationController extends Controller
{
    public function index()
    {
        $assignments = Assignment::with(['user', 'labSession'])->get();

        return view('admin.dashboard', [
            'staffCount'      => User::where('role', '!=', 'admin')->count(),
            'moduleCount'     => LabSession::distinct('module_code')->count(),
            'assignmentCount' => $assignments->where('is_draft', false)->count(),
            
            'assignments'     => $assignments,
            'users'           => User::where('role', '!=', 'admin')->get(),
            'modules'         => LabSession::all(), 
            'sessions'        => AcademicSession::all(), 
            'academicSessions' => AcademicSession::all()
        ]);
    }

    public function generateAutoSchedule(Request $request)
    {
        // FIX 1: Validate session ID exists
        $sessionId = $request->academic_session_id;
        if (!$sessionId) {
            return back()->with('error', 'Please select an academic session.');
        }

        return DB::transaction(function () use ($sessionId) {
            $labs = LabSession::where('academic_session_id', $sessionId)->get();
            $users = User::where('role', '!=', 'admin')->get();
            $count = 0;

            // Clear existing drafts
            Assignment::where('academic_session_id', $sessionId)
                      ->where('is_draft', true)
                      ->delete();

            foreach ($labs as $lab) {
                $assignedToLab = 0;

                foreach ($users as $user) {
                    if ($assignedToLab >= 2) break;

                    // 1. Calculate TOTAL hours
                    $totalAssigned = Assignment::where('staff_id', $user->staff_id)
                        ->where('academic_session_id', $sessionId)
                        ->sum('duration');

                    // 2. Check against max_hours
                    if (($totalAssigned + $lab->duration) > $user->max_hours) {
                        continue;
                    }

                    // 3. ICT-Specific Rule
                    if ($lab->type === 'ICT') {
                        $isAvailable = Availability::where('staff_id', $user->staff_id)
                            ->where('day', $lab->day)
                            ->where('start_time', '<=', $lab->start_time)
                            ->exists();

                        if (!$isAvailable) continue;
                    }

                    // 4. Time Conflict Validation
                    // FIX 2: Added 'use ($lab, $sessionId)' so the closure can see them
                    $hasTimeConflict = Assignment::where('staff_id', $user->staff_id)
                        ->whereHas('labSession', function($q) use ($lab, $sessionId) {
                            $q->where('day', $lab->day)
                              ->where('start_time', $lab->start_time)
                              ->where('academic_session_id', $sessionId);
                        })->exists();

                    if ($hasTimeConflict) continue;

                    // 5. Create Draft Assignment
                    Assignment::create([
                        'staff_id'            => $user->staff_id,
                        'academic_session_id' => $sessionId, // FIX 3: Corrected variable name
                        'module_code'         => $lab->module_code, // FIX 4: Use code, not ID
                        'category'            => $lab->type,
                        'duration'            => $lab->duration,
                        'is_draft'            => true,
                        'status'              => 'Draft'
                    ]);

                    $count++;
                    $assignedToLab++;
                }
            }

            return back()->with('success', "Auto-scheduler completed! Generated $count draft assignments.");
        });
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id'            => 'required|exists:users,staff_id',
            'academic_session_id' => 'required',
            'module_code'         => 'required', // FIX 5: Ensure name matches your form
            'category'            => 'required|in:CS,ICT',
            'duration'            => 'required|integer'
        ]);

        $user = User::where('staff_id', $request->staff_id)->first();
        $currentLoad = Assignment::where('staff_id', $user->staff_id)->sum('duration');

        if (($currentLoad + $request->duration) > $user->max_hours) {
            return back()->withErrors(["User exceeds their limit. Current load: {$currentLoad}h."]);
        }

        Assignment::create(array_merge($validated, ['is_draft' => false, 'status' => 'Confirmed']));

        return back()->with('success', 'Manual allocation confirmed.');
    }
}