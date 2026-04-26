<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\User;
use App\Models\Assignment;
use App\Models\Leave;
use App\Models\LabSession; // Added to support your Manual Override dropdown
use App\Models\AcademicSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Show the Admin Dashboard with all necessary metrics and personnel data.
     * This method ensures $user->id is available for the Edit links.
     */
    public function dashboard()
{
    // 1. Fetch counts for the statistics cards
    $staffCount = User::count();
    $moduleCount = Module::count();
    $assignmentCount = Assignment::count();

    // 2. Fetch data for tables and dropdowns
    $users = User::all(); 
    $modules = Module::all();
    $sessions = AcademicSession::all();
    $assignments = Assignment::with(['user', 'labSession'])->get();

    // 3. Calculate overloaded staff (based on 2 hours per lab session)
    $overloadedStaff = User::all()->filter(function($user) {
        // We multiply the count of assignments by 2 to get total hours
        return ($user->assignments()->count() * 2) > $user->max_hours;
    });

    // 4. Pass everything to the dashboard view
    return view('admin.dashboard', compact(
        'staffCount', 
        'moduleCount', 
        'assignmentCount', 
        'users', 
        'modules', 
        'sessions',
        'assignments',
        'overloadedStaff'
    ));
}

    /**
     * Show the Staff Registration Form.
     */
    public function registerForm()
    {
        return view('auth.register');
    }

    /**
     * Register a New Staff Member for the University of Botswana.
     */
    public function registerStaff(Request $request) 
    {
        $validated = $request->validate([
            'staff_id' => 'required|string|unique:users,staff_id|max:20',
            'name'     => 'required|string|max:255',
            'role'     => 'required|in:TA,Demo,Admin',
            'email'    => [
                'required',
                'email',
                'unique:users,email',
                'regex:/^[a-zA-Z0-9._%+-]+@ub\.ac\.bw$/i' 
            ],
            'max_hours' => 'required|integer|min:1',
        ], [
            'email.regex' => 'Registration failed: Only University of Botswana emails (@ub.ac.bw) are allowed.'
        ]);

        User::create([
            'staff_id'            => $validated['staff_id'],
            'name'                => $validated['name'],
            'email'               => $validated['email'],
            'role'                => $validated['role'],
            'max_hours'           => $validated['max_hours'],
            'cs_hours_completed'  => $request->cs_hours_completed ?? 0,
            'ict_hours_completed' => $request->ict_hours_completed ?? 0,
            'password'            => Hash::make($validated['staff_id']), 
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Staff member ' . $validated['name'] . ' registered successfully!');
    }

    /**
     * Show the Edit Staff View.
     */
    public function editStaff($id)
{
    // Search by the 'staff_id' column instead of the default primary key
    $user = User::where('staff_id', $id)->firstOrFail();
    
    return view('admin.edit_staff', compact('user'));
}

    /**
     * Update Staff Details.
     */
    public function updateStaff(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'role'      => 'required|in:TA,Demo,Admin',
            'max_hours' => 'required|integer|min:1',
        ]);

        $user->update([
            'name'                => $validated['name'],
            'role'                => $validated['role'],
            'max_hours'           => $validated['max_hours'],
            'cs_hours_completed'  => $request->cs_hours_completed ?? 0,
            'ict_hours_completed' => $request->ict_hours_completed ?? 0,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Staff details updated successfully.');
    }

    /**
     * Leave Management: View pending requests.
     */
    public function reviewLeaves()
    {
        $leaves = Leave::with('user')
            ->whereRaw('LOWER(status) = ?', ['pending'])
            ->orderBy('start_date', 'asc')
            ->get();
        return view('admin_leaves', compact('leaves')); 
    }

    /**
     * Leave Management Approval/Rejection.
     */
    public function approveLeave($id)
    {
        Leave::findOrFail($id)->update(['status' => 'approved']);
        return redirect()->back()->with('status', 'Leave request approved.');
    }

    public function rejectLeave($id)
    {
        Leave::findOrFail($id)->update(['status' => 'rejected']);
        return redirect()->back()->with('status', 'Leave request rejected.');
    }

    public function publishAssignments()
{
    // Turn all drafts into Live assignments
    \App\Models\Assignment::where('is_draft', 1)
        ->update([
            'is_draft' => 0,
            'status' => 'Published'
        ]);

    return back()->with('success', 'All assignments have been published to TAs!');
}

    public function destroyAssignment($id)
{
    $assignment = Assignment::findOrFail($id);
    $assignment->delete();

    return redirect()->back()->with('success', 'Assignment removed successfully.');
}
}