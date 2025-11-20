<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaffUnavailability;
use Illuminate\Http\Request;

class StaffLeaveController extends Controller
{
    /**
     * Display pending staff leave requests.
     */
    public function index()
    {
        $pendingRequests = StaffUnavailability::with(['staff', 'reportedBy'])
            ->where('approval_status', 'pending')
            ->orderBy('unavailable_date')
            ->orderBy('created_at')
            ->get();

        return view('admin.staff-leave.index', compact('pendingRequests'));
    }

    /**
     * Approve a leave request.
     */
    public function approve(StaffUnavailability $leave)
    {
        $leave->update([
            'approval_status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Leave request approved.');
    }

    /**
     * Reject a leave request.
     */
    public function reject(StaffUnavailability $leave)
    {
        $leave->update([
            'approval_status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Leave request rejected.');
    }
}
