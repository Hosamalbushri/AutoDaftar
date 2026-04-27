<?php

namespace Webkul\Web\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Webkul\Employee\Models\Employee;

class EmployeeSessionController extends Controller
{
    /**
     * Show the employee login page.
     */
    public function create(): RedirectResponse|View
    {
        if (auth()->guard('employee')->check()) {
            return redirect()->route('web.home.index');
        }

        return view('web::employees.sessions.login');
    }

    /**
     * Authenticate employee by email or phone.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'login' => ['required', 'string', 'max:191'],
            'password' => ['required', 'string', 'min:6'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $login = $request->string('login')->trim()->value();
        $password = (string) $request->input('password');
        $remember = (bool) $request->boolean('remember');

        $loginField = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $employee = Employee::query()
            ->where($loginField, $login)
            ->first();

        if (
            ! $employee
            || empty($employee->password)
            || ! Hash::check($password, $employee->password)
        ) {
            session()->flash('error', trans('web::app.employee.login.invalid-credentials'));

            return redirect()->back()->withInput($request->only('login'));
        }

        if (! $employee->status) {
            session()->flash('warning', trans('web::app.employee.login.inactive'));

            return redirect()->back()->withInput($request->only('login'));
        }

        auth()->guard('employee')->login($employee, $remember);

        session()->flash('success', trans('web::app.employee.login.login-success'));

        return redirect()->intended(route('web.home.index'));
    }

    /**
     * Logout the authenticated employee.
     */
    public function destroy(Request $request): RedirectResponse
    {
        auth()->guard('employee')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        session()->flash('success', trans('web::app.employee.login.logout-success'));

        return redirect()->route('employee.session.create');
    }
}
