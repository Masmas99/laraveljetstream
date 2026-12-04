<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the employees.
     */
    public function index()
    {
        $totalEmployees = Cache::remember(
            'employees.total',
            now()->addMinutes(10),
            fn () => Employee::query()->count(),
        );

        return view('admin.employees.index', compact('totalEmployees'));
    }

    /**
     * Return employee data for DataTables server-side processing.
     */
    public function data(Request $request)
    {
        $recordsTotal = Cache::remember(
            'employees.total',
            now()->addMinutes(10),
            fn () => Employee::query()->count(),
        );

        $search = trim((string) $request->input('search.value', ''));
        $query = Employee::query();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $search === ''
            ? $recordsTotal
            : (clone $query)->count();

        $orderableColumns = [
            0 => 'name',
            1 => 'nik',
            2 => 'address',
        ];

        $ordered = false;

        foreach ((array) $request->input('order', []) as $order) {
            $column = $orderableColumns[(int) ($order['column'] ?? -1)] ?? null;

            if ($column === null) {
                continue;
            }

            $direction = ($order['dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';

            $query->orderBy($column, $direction);
            $ordered = true;
        }

        if (! $ordered) {
            $query->orderByDesc('id');
        } else {
            $query->orderBy('id');
        }

        $length = (int) $request->input('length', 20);
        $length = $length > 0 ? min($length, 100) : 20;
        $start = max(0, (int) $request->input('start', 0));

        $canUpdate = auth()->user()?->can('employees.update') ?? false;

        $employees = $query
            ->select(['id', 'name', 'nik', 'address'])
            ->offset($start)
            ->limit($length)
            ->get()
            ->map(fn (Employee $employee) => [
                'id' => $employee->id,
                'name' => $employee->name,
                'nik' => $employee->nik,
                'address' => $employee->address,
                'edit_url' => $canUpdate
                    ? route('admin.employees.edit', $employee)
                    : null,
            ]);

        return response()->json([
            'draw' => (int) $request->input('draw', 0),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $employees,
        ]);
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create()
    {
        return view('admin.employees.create');
    }

    /**
     * Store a newly created employee.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16', 'unique:employees,nik'],
            'address' => ['required', 'string', 'max:1000'],
        ]);

        Employee::create($data);

        Cache::forget('employees.total');

        return redirect()
            ->route('admin.employees.index')
            ->with('status', 'Karyawan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the given employee.
     */
    public function edit(Employee $employee)
    {
        return view('admin.employees.edit', compact('employee'));
    }

    /**
     * Update the given employee.
     */
    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => [
                'required',
                'digits:16',
                Rule::unique('employees', 'nik')->ignore($employee->id),
            ],
            'address' => ['required', 'string', 'max:1000'],
        ]);

        $employee->update($data);

        Cache::forget('employees.total');

        return redirect()
            ->route('admin.employees.index')
            ->with('status', 'Karyawan berhasil diperbarui.');
    }

    /**
     * Remove the given employee.
     */
    public function destroy(Request $request, Employee $employee)
    {
        $employee->delete();

        Cache::forget('employees.total');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Karyawan berhasil dihapus.',
            ]);
        }

        return redirect()
            ->route('admin.employees.index')
            ->with('status', 'Karyawan berhasil dihapus.');
    }
}
