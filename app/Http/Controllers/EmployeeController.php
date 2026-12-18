<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\models\Employee;

class EmployeeController extends Controller
{
    public function index()
{
        DB::enableQueryLog();


        /*
        
         // N+1 problem

        $employees = Employee::all();
        foreach ($employees as $employee) {
            $employee->department;
        }
        */


        $employees= Employee::with('department')->get();


        $queries = DB::getQueryLog();

        return view('employees.index', compact('employees', 'queries'));
    }
    
}
