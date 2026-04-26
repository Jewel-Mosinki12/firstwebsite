<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\User;
use App\Models\Session;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class AssignmentController extends Controller
{
    /**
     * MANUAL ASSIGNMENT:
     * Used for CS modules or individual manual overrides.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validation
        $request->validate([
            'user_id'        => 'required|exists:users,staff_id',
            'session_id'     => 'required|exists:sessions,id',
            'module_code'      => 'required|exists:modules,module_code',
            'category'       => 'required|in:CS,ICT',
            'role'           => 'required|in:TA,Demonstrator',
            'hours_assigned' => 'required|numeric|min:1',
            'module_code'    => 'nullable|string',
            'module_name'    => 'nullable|string',
        ]);

        // 2. Identify the Staff Member and the target Session
        $user = User::where('staff_id', $request->user_id)->firstOrFail();
        $newSession = Session::findOrFail($request->session_id);
        
        // 3. THE TIME CONFLICT CHECK (The Bridge between CS & ICT)
        $conflict = Assignment::where('user_id', $request->user_id)
            ->whereHas('session', function($query) use ($newSession) {
                $query->where('day', $newSession->day)
                      ->where('time_slot', $newSession->time_slot);
            })->exists();

        if ($conflict) {
            return back()->withErrors([
                'session_id' => "Conflict! $user->name is already scheduled for another session on {$newSession->day} at {$newSession->time_slot}."
            ])->withInput();
        }

        // 4. Workload Calculation & 10/13 Hour Limit Guard
        $currentHours = $user->assignments()->sum('hours_assigned');
        $newTotal = $currentHours + $request->hours_assigned;
        $limit = ($request->role === 'TA') ? 10 : 13;

        if ($newTotal > $limit) {
            return back()->withErrors([
                'hours_assigned' => "Limit reached! $user->name has {$currentHours}h. Adding {$request->hours_assigned}h exceeds the {$limit}h limit."
            ])->withInput();
        }

        // 5. Execute Assignment
        Assignment::create([
            'user_id'        => $request->user_id,
            'session_id'     => $request->session_id,
            'module_code'      => $request->module_code,
            'module_code'    => $request->module_code,
            'module_name'    => $request->module_name,
            'role'           => $request->role,
            'category'       => $request->category,
            'hours_assigned' => $request->hours_assigned,
            'is_draft'       => false,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', "Success! Assignment confirmed for $user->name.");
    }

    /**
     * AUTOMATED SCHEDULING:
     * Used for ICT modules to automatically pair TAs with sessions.
     */
    public function autoScheduleICT(): RedirectResponse
    {
        // 1. Get all ICT sessions that don't have an assignment yet
        $ictSessions = Session::where('category', 'ICT')
            ->whereDoesntHave('assignments')
            ->get();

        foreach ($ictSessions as $session) {
            // 2. FIND AVAILABLE TAs
            // We filter out anyone who has a conflict (CS or ICT) at this time
            $availableTAs = User::where('role', 'TA')
                ->whereDoesntHave('assignments.session', function($q) use ($session) {
                    $q->where('day', $session->day)
                      ->where('time_slot', $session->time_slot);
                })
                // 3. Check submitted availability
                ->whereHas('availabilities', function($q) use ($session) {
                    $q->where('day', $session->day)
                      ->where('time_slot', $session->time_slot);
                })
                ->get();

            // 4. PICK THE BEST TA (Lowest workload first for fairness)
            $selectedTA = $availableTAs->sortBy(function($user) {
                return $user->assignments()->sum('hours_assigned');
            })->first();

            // 5. CREATE ASSIGNMENT (Limit Check: 10h for TAs)
            if ($selectedTA) {
                $currentLoad = $selectedTA->assignments()->sum('hours_assigned');
                if (($currentLoad + 2) <= 10) {
                    Assignment::create([
                        'user_id' => $selectedTA->staff_id,
                        'session_id' => $session->id,
                        'module_code' => $session->module_code,
                        'category' => 'ICT',
                        'role' => 'TA',
                        'hours_assigned' => 2, 
                        'is_draft' => true, // Admin can review these before they go live
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Automated schedule generated for ICT modules!');
    }
    public function destroy($id)
{
    $assignment = Assignment::findOrFail($id);
    $assignment->delete();

    return redirect()->back()->with('success', 'Assignment removed.');
 }

    /**
     * Publish all current draft assignments.
     */
    public function publish(): RedirectResponse
    {
        $draftCount = Assignment::where('is_draft', true)->count();

        if ($draftCount === 0) {
            return redirect()->back()->with('status', 'No draft assignments found to publish.');
        }

        Assignment::where('is_draft', true)->update([
            'is_draft' => false,
            'status' => 'Published',
        ]);

        return redirect()->back()->with('success', "{$draftCount} draft assignments published successfully.");
    }
}