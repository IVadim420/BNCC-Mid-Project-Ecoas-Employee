<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Employee;

class EmployeeController extends Controller
{
    public function showEmployee(){
        $EmployeeList = Employee::all();
        return view('welcome', compact('EmployeeList'));
    }

    public function showCreate(){
        return view('create');
    }

    public function create (Request $req){
        $req->validate([
            'name' => 'required|string|min:5|max:20',
            'age' => 'required|integer|min:21',
            'address' => 'required|string|min:10|max:40',
            'phone_number' => 'required|string|min:9|max:12|starts_with:08'
        ]);

        Employee::create([
            'name' => $req->name,
            'age' => $req->age,
            'address' => $req->address,
            'phone_number' => $req->phone_number
        ]);

        return redirect()->route('showEmployee');
    }
    
    public function showUpdate($id){
        $employee = Employee::findOrFail($id);
        return view('update', compact('employee'));
    }

    public function update(Request $req, $id){
        $req->validate([
            'name' => 'required|string|min:5|max:20',
            'age' => 'required|integer|min:21',
            'address' => 'required|string|min:10|max:40',
            'phone_number' => 'required|string|min:9|max:12|starts_with:08'
        ]);

        $employee = Employee::findOrFail($id);
        $employee->name = $req->name;
        $employee->age = $req->age;
        $employee->address = $req->address;
        $employee->phone_number = $req->phone_number;
        $employee->save();

        return redirect()->route('showEmployee');
    }

    public function delete($id){
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('showEmployee');
    }
}

