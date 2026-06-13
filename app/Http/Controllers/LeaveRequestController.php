<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $leaveRequests = LeaveRequest::with('employee')
            ->latest()
            ->get();

        return view('leave.index', compact('leaveRequests'));
    }

    public function create()
    {
        $employees = Employee::all();

        return view('leave.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'leave_type' => 'required',
            'start_date' => 'required',
            'end_date' => 'required'
        ]);

        LeaveRequest::create($request->all());

        return redirect('/leave')
            ->with('success', 'Leave request submitted.');
    }

    public function approve($id)
    {
        $leave = LeaveRequest::findOrFail($id);

        $leave->update([
            'status' => 'Approved'
        ]);

        return back()->with('success', 'Leave approved.');
    }

    public function reject($id)
    {
        $leave = LeaveRequest::findOrFail($id);

        $leave->update([
            'status' => 'Rejected'
        ]);

        return back()->with('success', 'Leave rejected.');
    }
}
