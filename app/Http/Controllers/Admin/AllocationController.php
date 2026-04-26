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
use Carbon\Carbon;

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
        $sessionId = (int) ($request->academic_session_id ?? 0);
        if ($sessionId <= 0) {
            $sessionId = (int) AcademicSession::query()->orderByDesc('id')->value('id');
        }

        if ($sessionId <= 0) {
            return back()->with('error', 'No academic sessions found. Please create one first.');
        }

        if (!AcademicSession::find($sessionId)) {
            return back()->with('error', 'Selected academic session does not exist.');
        }

        return DB::transaction(function () use ($sessionId) {
            $labs = LabSession::where('academic_session_id', $sessionId)
                ->where('type', 'ICT')
                ->get()
                ->map(function ($lab) {
                    $start = Carbon::parse($lab->start_time);
                    $duration = (int) ($lab->duration ?? 0);
                    $lab->computed_end_time = $start->copy()->addHours($duration)->format('H:i:s');
                    return $lab;
                });

            if ($labs->isEmpty()) {
                return back()->with('error', 'No ICT sessions found for the selected academic session.');
            }

            // Remove prior drafts for this session before generating a fresh draft set.
            Assignment::where('academic_session_id', $sessionId)
                ->where('is_draft', true)
                ->delete();

            $tas = User::whereRaw('LOWER(TRIM(role)) IN (?, ?)', ['ta', 'demonstrator'])->get()
                ->filter(fn ($u) => strtolower(trim((string) $u->role)) === 'ta')
                ->values();
            $demos = User::whereRaw('LOWER(TRIM(role)) IN (?, ?)', ['demo', 'demonstrator'])->get()
                ->filter(fn ($u) => in_array(strtolower(trim((string) $u->role)), ['demo', 'demonstrator'], true))
                ->values();

            $limits = ['ta' => 10, 'demo' => 13];
            $currentHours = [];

            foreach ($tas as $user) {
                $currentHours[$user->staff_id] = (int) Assignment::where('staff_id', $user->staff_id)
                    ->where('category', 'ICT')
                    ->sum('duration');
            }

            foreach ($demos as $user) {
                if (!array_key_exists($user->staff_id, $currentHours)) {
                    $currentHours[$user->staff_id] = (int) Assignment::where('staff_id', $user->staff_id)
                        ->where('category', 'ICT')
                        ->sum('duration');
                }
            }

            $scheduled = [];
            $unfilled = [];
            $created = 0;

            while ($labs->isNotEmpty()) {
                // Prioritize hard-to-fill sessions first.
                $labs = $labs->sortBy(function ($lab) use (&$scheduled, $tas, $demos, $currentHours, $limits, $labs) {
                    $remainingDurations = $labs->pluck('duration')->map(fn ($d) => (int) $d)->all();
                    $taCount = $this->rankEligibleUsers($tas, $lab, $scheduled, $currentHours, $limits['ta'], 'ta', $remainingDurations)->count();
                    $demoCount = $this->rankEligibleUsers($demos, $lab, $scheduled, $currentHours, $limits['demo'], 'demo', $remainingDurations)->count();
                    return $taCount + $demoCount;
                })->values();

                $lab = $labs->shift();
                $remainingDurations = $labs->pluck('duration')->map(fn ($d) => (int) $d)->all();

                $picked = [
                    'ta' => collect(),
                    'demo' => collect(),
                ];

                $picked['ta'] = $this->rankEligibleUsers($tas, $lab, $scheduled, $currentHours, $limits['ta'], 'ta', $remainingDurations)->take(2)->values();
                $demoRequired = $demos->count() > 0;
                $picked['demo'] = $demoRequired
                    ? $this->rankEligibleUsers($demos, $lab, $scheduled, $currentHours, $limits['demo'], 'demo', $remainingDurations)->take(1)->values()
                    : collect();

                if ($picked['ta']->count() < 2 || ($demoRequired && $picked['demo']->count() < 1)) {
                    $unfilled[] = "{$lab->module_code} ({$lab->day} {$lab->start_time})";
                    continue;
                }

                foreach (['ta', 'demo'] as $group) {
                    foreach ($picked[$group] as $user) {
                        Assignment::create([
                            'staff_id'            => $user->staff_id,
                            'module_code'         => $lab->module_code,
                            'module_id'           => $lab->module_code,
                            'academic_session_id' => $sessionId,
                            'category'            => 'ICT',
                            'duration'            => (int) $lab->duration,
                            'venue'               => $lab->location,
                            'start_time'          => $lab->start_time,
                            'end_time'            => $lab->computed_end_time,
                            'day_of_week'         => $lab->day,
                            'status'              => 'Draft',
                            'is_draft'            => true,
                        ]);

                        $scheduled[$user->staff_id][] = [
                            'day' => $lab->day,
                            'start' => $lab->start_time,
                            'end' => $lab->computed_end_time,
                        ];
                        $currentHours[$user->staff_id] = (int) $currentHours[$user->staff_id] + (int) $lab->duration;
                        $created++;
                    }
                }
            }

            $message = "Auto-scheduler completed. Generated {$created} draft assignments.";
            if ($demos->count() === 0) {
                $message .= ' No Demo/Demonstrator users were found, so schedule was generated with TAs only.';
            }
            if (!empty($unfilled)) {
                $message .= ' Unfilled sessions: ' . implode(', ', $unfilled) . '.';
            }

            return back()->with('success', $message);
        });
    }

    private function rankEligibleUsers($users, $lab, array $scheduled, array $currentHours, int $limit, string $roleGroup, array $remainingDurations)
    {
        return $users
            ->filter(function ($user) use ($lab, $scheduled, $currentHours, $limit, $roleGroup, $remainingDurations) {
                $staffId = $user->staff_id;
                $hoursNow = (int) ($currentHours[$staffId] ?? 0);
                $newHours = $hoursNow + (int) $lab->duration;

                if ($newHours > $limit) {
                    return false;
                }

                if (!$this->isAvailableForLab($staffId, $lab)) {
                    return false;
                }

                if ($this->hasTimeConflict($staffId, $lab, $scheduled)) {
                    return false;
                }

                // Prefer assignments that can still reach exact target hours with remaining session durations.
                return $this->canStillReachTarget($newHours, $limit, $remainingDurations);
            })
            ->sortBy(function ($user) use ($currentHours, $roleGroup) {
                $hours = (int) ($currentHours[$user->staff_id] ?? 0);
                // Secondary sort by staff_id for deterministic output.
                return sprintf('%03d-%s-%s', $hours, $roleGroup, $user->staff_id);
            })
            ->values();
    }

    private function isAvailableForLab(string $staffId, $lab): bool
    {
        return Availability::where('user_id', $staffId)
            ->where('day', $lab->day)
            ->where('start_time', '<=', $lab->start_time)
            ->where('end_time', '>=', $lab->computed_end_time)
            ->exists();
    }

    private function hasTimeConflict(string $staffId, $lab, array $scheduled): bool
    {
        $newStart = Carbon::parse($lab->start_time);
        $newEnd = Carbon::parse($lab->computed_end_time);

        $existing = Assignment::where('staff_id', $staffId)
            ->where('day_of_week', $lab->day)
            ->get(['start_time', 'end_time', 'day_of_week']);

        foreach ($existing as $slot) {
            $start = Carbon::parse($slot->start_time);
            $end = Carbon::parse($slot->end_time);
            if ($newStart < $end && $newEnd > $start) {
                return true;
            }
        }

        foreach ($scheduled[$staffId] ?? [] as $slot) {
            if ($slot['day'] !== $lab->day) {
                continue;
            }
            $start = Carbon::parse($slot['start']);
            $end = Carbon::parse($slot['end']);
            if ($newStart < $end && $newEnd > $start) {
                return true;
            }
        }

        return false;
    }

    private function canStillReachTarget(int $current, int $target, array $remainingDurations): bool
    {
        if ($current === $target) {
            return true;
        }

        if ($current > $target) {
            return false;
        }

        $needed = $target - $current;
        $reachable = array_fill(0, $needed + 1, false);
        $reachable[0] = true;

        foreach ($remainingDurations as $duration) {
            $duration = (int) $duration;
            if ($duration <= 0) {
                continue;
            }

            for ($i = $needed; $i >= $duration; $i--) {
                if ($reachable[$i - $duration]) {
                    $reachable[$i] = true;
                }
            }
        }

        return $reachable[$needed];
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