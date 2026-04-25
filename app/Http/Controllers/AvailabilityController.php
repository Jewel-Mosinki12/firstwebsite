<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Availability; 
use Illuminate\Support\Facades\Auth;

class AvailabilityController extends Controller
{
    /**
     * Show the ICT Availability form.
     */
    public function availabilityForm()
    {
        // Renders the page with your UB logo and day buttons
        return view('user.availability'); 
    }

    /**
     * Update and save the ICT Availability slot.
     */
    public function updateAvailability(Request $request)
    {
        // 1. Validation: Ensures every field from your form is present
        $request->validate([
            'day' => 'required',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time', // Ensures time isn't backwards
            'type' => 'required',
        ]);

        try {
            $user = Auth::user();

            // 2. The "Clean Slate" Logic: 
            // This prevents the table from getting messy with duplicate old slots
            // for the same day/time for this specific staff member.
            Availability::where('user_id', $user->id)
                        ->where('day', $request->day)
                        ->delete();

            // 3. Create the new entry in the 'availabilities' table
            // This populates the columns you see in your phpMyAdmin
            Availability::create([
                'user_id'    => $user->id,
                'staff_id'   => $user->staff_id, // Including staff_id if your table uses it
                'day'        => $request->day,
                'start_time' => $request->start_time,
                'end_time'   => $request->end_time,
                'type'       => $request->type,
            ]);

            return redirect()->back()->with('success', 'Availability updated for ' . $request->day);

        } catch (\Exception $e) {
            // If the database crashes, this tells you exactly why instead of showing a red screen
            return redirect()->back()->with('error', 'Database Error: ' . $e->getMessage());
        }
    }
}