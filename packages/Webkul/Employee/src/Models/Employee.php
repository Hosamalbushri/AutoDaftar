<?php

namespace Webkul\Employee\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Webkul\Employee\Contracts\Employee as EmployeeContract;
use Webkul\User\Models\UserProxy;

class Employee extends Authenticatable implements EmployeeContract
{
    protected $table = 'employees';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'position',
        'status',
        'user_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Get the user that owns the employee.
     */
    public function user()
    {
        return $this->belongsTo(UserProxy::modelClass());
    }
}
