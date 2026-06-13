<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use Barryvdh\DomPDF\Facade\Pdf;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('department');

        // Search
        if ($request->search) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%")

                    ->orWhereHas('department', function ($dept) use ($search) {

                        $dept->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $employees = $query->latest()->paginate(5)->withQueryString();

        return view('employees.index', compact('employees'));
    }

    public function show($id)
    {
        $employee = Employee::with('department')->findOrFail($id);

        return view('employees.show', compact('employee'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('employees.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'department_id' => 'required',
            'position' => 'required',
            'salary' => 'required|numeric',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('employees', 'public');
        }

        Employee::create([
            'name' => $request->name,
            'email' => $request->email,
            'department_id' => $request->department_id,
            'position' => $request->position,
            'salary' => $request->salary,
            'photo' => $photoPath
        ]);
        return redirect('/employees')->with('success', 'Employee added');
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);

        $departments = Department::all();

        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'department_id' => 'required',
            'position' => 'required',
            'salary' => 'required|numeric',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $employee = Employee::findOrFail($id);

        $photoPath = $employee->photo; // keep old photo by default

        if ($request->hasFile('photo')) {
            // optional: delete old photo (clean project practice)
            if ($employee->photo && file_exists(storage_path('app/public/' . $employee->photo))) {
                unlink(storage_path('app/public/' . $employee->photo));
            }

            $photoPath = $request->file('photo')->store('employees', 'public');
        }

        $employee->update([
            'name' => $request->name,
            'email' => $request->email,
            'department_id' => $request->department_id,
            'position' => $request->position,
            'salary' => $request->salary,
            'photo' => $photoPath
        ]);

        return redirect('/employees')->with('success', 'Employee updated successfully');
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();
        return redirect('/employees')->with('success', 'Employee deleted successfully');
    }

    public function exportPdf()
    {
        $employees = Employee::with('department')->get();
        $pdf = Pdf::loadView('employees.pdf', compact('employees'));
        return $pdf->download('employees-report.pdf');
    }
}
