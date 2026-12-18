<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentQueryController extends Controller
{
      public function departmentsWithEmployees()
    {
        $departments = Department::whereHas('employees')->get();

        return view(
            'departments.with-employees',
            compact('departments')
        );
    }


    public function departmentsWithoutEmployees()
    {
        $departments = Department::whereDoesntHave('employees')->get();

        return view(
            'departments.without-employees',
            compact('departments')
        );
    }
}
