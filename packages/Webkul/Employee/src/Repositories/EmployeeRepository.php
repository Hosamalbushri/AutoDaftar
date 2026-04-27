<?php

namespace Webkul\Employee\Repositories;

use Webkul\Core\Eloquent\Repository;

class EmployeeRepository extends Repository
{
    /**
     * Searchable fields.
     */
    protected $fieldSearchable = [
        'name',
        'email',
        'phone',
        'position',
        'status',
        'user_id',
    ];

    /**
     * Specify model class name.
     *
     * @return mixed
     */
    public function model()
    {
        return 'Webkul\Employee\Contracts\Employee';
    }
}
