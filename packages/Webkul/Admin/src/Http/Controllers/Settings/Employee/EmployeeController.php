<?php

namespace Webkul\Admin\Http\Controllers\Settings\Employee;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Webkul\Admin\DataGrids\Settings\EmployeeDataGrid;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Employee\Repositories\EmployeeRepository;

class EmployeeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(protected EmployeeRepository $employeeRepository) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            return datagrid(EmployeeDataGrid::class)->process();
        }

        return view('admin::settings.employees.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin::settings.employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(): RedirectResponse
    {
        $this->validate(request(), [
            'name' => ['required', 'max:100'],
            'email' => ['required', 'email', 'max:191', 'unique:employees,email'],
            'password' => ['required', 'string', 'min:6'],
            'phone' => ['nullable', 'max:30'],
            'position' => ['nullable', 'max:100'],
            'status' => ['nullable', 'boolean'],
        ]);

        Event::dispatch('settings.employee.create.before');

        $this->employeeRepository->create(array_merge(request()->only([
            'name',
            'email',
            'phone',
            'position',
        ]), [
            'password' => Hash::make((string) request()->input('password')),
            'status' => (bool) request()->input('status', 0),
            'user_id' => auth()->guard('user')->user()->id,
        ]));

        Event::dispatch('settings.employee.create.after');

        session()->flash('success', trans('admin::app.settings.employees.index.create-success'));

        return redirect()->route('admin.settings.employees.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View
    {
        $employee = $this->employeeRepository->findOrFail($id);

        return view('admin::settings.employees.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(int $id): RedirectResponse
    {
        $this->validate(request(), [
            'name' => ['required', 'max:100'],
            'email' => ['required', 'email', 'max:191', 'unique:employees,email,'.$id],
            'password' => ['nullable', 'string', 'min:6'],
            'phone' => ['nullable', 'max:30'],
            'position' => ['nullable', 'max:100'],
            'status' => ['nullable', 'boolean'],
        ]);

        Event::dispatch('settings.employee.update.before', $id);

        $data = array_merge(request()->only([
            'name',
            'email',
            'phone',
            'position',
        ]), [
            'status' => (bool) request()->input('status', 0),
        ]);

        if (request()->filled('password')) {
            $data['password'] = Hash::make((string) request()->input('password'));
        }

        $this->employeeRepository->update($data, $id);

        Event::dispatch('settings.employee.update.after', $id);

        session()->flash('success', trans('admin::app.settings.employees.index.update-success'));

        return redirect()->route('admin.settings.employees.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $this->employeeRepository->findOrFail($id);

        try {
            Event::dispatch('settings.employee.delete.before', $id);

            $this->employeeRepository->delete($id);

            Event::dispatch('settings.employee.delete.after', $id);

            return response()->json([
                'message' => trans('admin::app.settings.employees.index.delete-success'),
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => trans('admin::app.settings.employees.index.delete-failed'),
            ], 400);
        }
    }
}
