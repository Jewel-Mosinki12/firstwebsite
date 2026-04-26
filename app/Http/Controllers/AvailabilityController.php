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
        $request->validate([
            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|after:start_time', // Ensures time isn't backwards
            'type' => 'required',
        ]);

        try {
            $user = Auth::user();
            $staffId = $user->staff_id;

            // Keep one availability slot per user per day.
            Availability::updateOrCreate(
                [
                    'user_id' => $staffId,
                    'day' => $request->day,
                ],
                [
                    'start_time' => $request->start_time,
                    'end_time' => $request->end_time,
                    'type' => $request->type,
                ]
            );

            return redirect()->back()->with('success', 'Availability updated for ' . $request->day);

        } catch (\Exception $e) {
            // If the database crashes, this tells you exactly why instead of showing a red screen
            return redirect()->back()->with('error', 'Database Error: ' . $e->getMessage());
        }
    }
}