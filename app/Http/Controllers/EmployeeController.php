<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('position')->get();

        return view('employee.index', compact('employees'));
    }

    public function create()
    {
        $positions = Position::all();

        return view('employee.create', compact('positions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'age' => 'required|integer|min:1',
            'position' => 'required|exists:positions,id',
            'cv' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $employee = new Employee();
        $employee->firstname = $validated['firstname'];
        $employee->lastname = $validated['lastname'];
        $employee->email = $validated['email'];
        $employee->age = $validated['age'];
        $employee->position_id = $validated['position'];

        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $encryptedFilename = Str::uuid() . '.pdf';

            $file->storeAs('files', $encryptedFilename, 'local');

            $employee->original_filename = $file->getClientOriginalName();
            $employee->encrypted_filename = $encryptedFilename;
        }

        $employee->save();

        return redirect()->route('employees.index')
            ->with('success', 'Employee berhasil ditambahkan.');
    }

    public function show(Employee $employee)
    {
        return view('employee.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $positions = Position::all();

        return view('employee.edit', compact('employee', 'positions'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'age' => 'required|integer|min:1',
            'position' => 'required|exists:positions,id',
            'cv' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $employee->firstname = $validated['firstname'];
        $employee->lastname = $validated['lastname'];
        $employee->email = $validated['email'];
        $employee->age = $validated['age'];
        $employee->position_id = $validated['position'];

        if ($request->hasFile('cv')) {
            if ($employee->encrypted_filename) {
                Storage::disk('local')->delete(
                    'files/' . $employee->encrypted_filename
                );
            }

            $file = $request->file('cv');
            $encryptedFilename = Str::uuid() . '.pdf';

            $file->storeAs('files', $encryptedFilename, 'local');

            $employee->original_filename = $file->getClientOriginalName();
            $employee->encrypted_filename = $encryptedFilename;
        }

        $employee->save();

        return redirect()->route('employees.show', $employee->id)
            ->with('success', 'Employee berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->encrypted_filename) {
            Storage::disk('local')->delete(
                'files/' . $employee->encrypted_filename
            );
        }

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee berhasil dihapus.');
    }

    public function downloadFile($id)
    {
        $employee = Employee::findOrFail($id);

        if (
            !$employee->encrypted_filename ||
            !Storage::disk('local')->exists(
                'files/' . $employee->encrypted_filename
            )
        ) {
            abort(404, 'File CV tidak ditemukan.');
        }

        $downloadName = Str::slug(
            $employee->firstname . '_' . $employee->lastname
        ) . '_cv.pdf';

        return Storage::disk('local')->download(
            'files/' . $employee->encrypted_filename,
            $downloadName
        );
    }
}
