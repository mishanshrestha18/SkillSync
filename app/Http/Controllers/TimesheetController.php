<?php

namespace App\Http\Controllers;

use App\Constants\TimesheetStatus;
use App\Models\Timesheet;
use App\Services\TimesheetService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class TimesheetController extends Controller
{
    protected $timesheetService;

    public function __construct(TimesheetService $timesheetService)
    {
        $this->timesheetService = $timesheetService;
    }

    public function index()
    {
        $timesheets = Timesheet::whereHas('contract', function ($query) {
            $query->where('user_id', Auth::id());
        })->with('contract.project')->latest()->get();

        $contracts = \App\Models\Contract::where('user_id', Auth::id())
            ->with('project')
            ->get();

        return Inertia::render('Dashboard', [
            'timesheets' => $timesheets,
            'contracts' => $contracts,
            'summary' => [
                'total_hours' => $timesheets->sum('hours'),
                'pending_payment' => $timesheets->where('status', TimesheetStatus::APPROVED)->sum(function ($t) {
                    return $t->hours * $t->contract->hourly_rate;
                }),
                'approved_count' => $timesheets->where('status', TimesheetStatus::APPROVED)->count(),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contract_id' => 'required|exists:contracts,id',
            'service_date' => 'required|date',
            'hours' => 'required|numeric|min:0.1|max:24',
            'description' => 'nullable|string',
        ]);

        // Additional validation: Check if user already logged > 24 hours for this date across all timesheets
        $totalHours = Timesheet::where('service_date', $request->service_date)
            ->whereHas('contract', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->sum('hours');

        if (($totalHours + $request->hours) > 24) {
            return back()->withErrors(['hours' => 'Total hours for this date cannot exceed 24.']);
        }

        Timesheet::create([
            'contract_id' => $validated['contract_id'],
            'service_date' => $validated['service_date'],
            'hours' => $validated['hours'],
            'description' => $validated['description'],
            'status' => TimesheetStatus::DRAFT,
        ]);

        return redirect()->route('dashboard');
    }

    public function update(Request $request, Timesheet $timesheet)
    {
        // Simple status update for demo purposes, in real app would use Service for transitions
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', TimesheetStatus::all()),
        ]);

        if ($validated['status'] === TimesheetStatus::APPROVED) {
            $this->timesheetService->approve($timesheet, Auth::user());
        } elseif ($validated['status'] === TimesheetStatus::REJECTED) {
            $this->timesheetService->reject($timesheet, Auth::user());
        } else {
            $timesheet->update(['status' => $validated['status']]);
        }

        return redirect()->back();
    }
}
