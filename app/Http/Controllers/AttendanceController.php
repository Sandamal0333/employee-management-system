<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('employee')
            ->latest()
            ->get();

        return view('attendance.index', compact('attendances'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('attendance.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'date' => 'required',
            'status' => 'required',
            'check_in' => 'nullable',
            'check_out' => 'nullable'
        ]);

        $exists = Attendance::where('employee_id', $request->employee_id)
            ->where('date', $request->date)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', 'Attendance already exists for this employee on this date.');
        }

        Attendance::create([
            'employee_id' => $request->employee_id,
            'date' => $request->date,
            'status' => $request->status,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out
        ]);

        return redirect('/attendance')
            ->with('success', 'Attendance saved successfully.');
    }

    public function report()
    {
        $employees = Employee::with('attendances')->get();
        return view('attendance.report', compact('employees'));
    }
}
