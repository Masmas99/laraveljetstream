<?php

namespace App\Livewire\Admin\Employees;

use App\Models\Employee;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Form extends Component
{
    #[Locked]
    public ?Employee $employee = null;

    public string $name = '';

    public string $nik = '';

    public string $address = '';

    public function mount(): void
    {
        $employee = $this->employee;

        abort_unless(auth()->user()?->can($employee ? 'employees.update' : 'employees.create'), 403);

        if (! $employee) {
            return;
        }

        $this->name = $employee->name;
        $this->nik = $employee->nik;
        $this->address = $employee->address;
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'nik' => [
                'required',
                'digits:16',
                Rule::unique('employees', 'nik')->ignore($this->employee?->id),
            ],
            'address' => ['required', 'string', 'max:1000'],
        ];
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can($this->employee ? 'employees.update' : 'employees.create'), 403);

        $data = $this->validate();

        if ($this->employee) {
            $this->employee->update($data);

            session()->flash('status', 'Karyawan berhasil diperbarui.');
        } else {
            Employee::create($data);

            session()->flash('status', 'Karyawan berhasil ditambahkan.');
        }

        Cache::forget('employees.total');

        $this->redirectRoute('admin.employees.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.employees.form');
    }
}
