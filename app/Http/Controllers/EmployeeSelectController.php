<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeSelectController extends Controller
{
   public function index()
    {
        $employees = Employee::select('id', 'name', 'email')->get();

        return view('employees.select', compact('employees'));
    }
}
