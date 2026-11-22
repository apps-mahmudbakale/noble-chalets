<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        $staff = Staff::orderBy('department')->orderBy('name')->get();

        $stats = [
            'total' => $staff->count(),
            'on_duty' => $staff->whereIn('status', ['active', 'on_task'])->count(),
            'on_task' => $staff->where('status', 'on_task')->count(),
            'off_shift' => $staff->where('status', 'off_shift')->count(),
        ];

        $departments = $staff->groupBy('department')->map(fn ($members) => [
            'total' => $members->count(),
            'on_duty' => $members->whereIn('status', ['active', 'on_task'])->count(),
        ]);

        return view('staff.index', compact('staff', 'stats', 'departments'));
    }

    public function create(): View
    {
        return view('staff.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Staff::create($this->validatedData($request));

        return redirect()->route('staff.index')->with('status', 'Staff member added successfully.');
    }

    public function edit(Staff $staff): View
    {
        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff): RedirectResponse
    {
        $staff->update($this->validatedData($request, $staff));

        return redirect()->route('staff.index')->with('status', 'Staff member updated successfully.');
    }

    public function destroy(Staff $staff): RedirectResponse
    {
        $staff->delete();

        return redirect()->route('staff.index')->with('status', 'Staff member removed successfully.');
    }

    private function validatedData(Request $request, ?Staff $staff = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'department' => ['required', 'in:'.implode(',', Staff::DEPARTMENTS)],
            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:staff,email'.($staff ? ','.$staff->id : ''),
            ],
            'phone' => ['nullable', 'string', 'max:50'],
            'shift' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'status' => ['required', 'in:'.implode(',', Staff::STATUSES)],
        ]);
    }
}
