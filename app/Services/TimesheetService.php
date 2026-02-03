<?php

namespace App\Services;

use App\Constants\Role;
use App\Constants\TimesheetStatus;
use App\Models\Timesheet;
use App\Models\User;
use Exception;

class TimesheetService
{
    public function approve(Timesheet $timesheet, User $user): Timesheet
    {
        if ($user->role !== Role::MANAGER) {
            throw new Exception('Only managers can approve timesheets.');
        }

        if ($timesheet->status !== TimesheetStatus::SUBMITTED) {
            throw new Exception('Only submitted timesheets can be approved.');
        }

        $timesheet->update(['status' => TimesheetStatus::APPROVED]);

        return $timesheet;
    }

    public function reject(Timesheet $timesheet, User $user): Timesheet
    {
        if ($user->role !== Role::MANAGER) {
            throw new Exception('Only managers can reject timesheets.');
        }

        if ($timesheet->status !== TimesheetStatus::SUBMITTED) {
            throw new Exception('Only submitted timesheets can be rejected.');
        }

        $timesheet->update(['status' => TimesheetStatus::REJECTED]);

        return $timesheet;
    }
}
