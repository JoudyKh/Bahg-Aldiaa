<?php

namespace App\Services\Admin\Employee;
use App\Models\Branch;
use App\Models\Employee;
use Illuminate\Support\Facades\Storage;

class EmployeeService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function store(Branch $branch, array $data)
    {
        foreach($data as $employee){
            if(isset($employee['image'])){
                
                // $filename = uniqid() . uniqid() . '.' . $employee['image']->getClientOriginalExtension();
                // $path = $employee['image']->storeAs('employees', $filename, 'public');
                // $storedPath = str_replace('public/', '', $path);
                // $employee['image'] = $storedPath;
                $employee['image'] = $employee['image']->storePublicly('employees', 'public');
            }
            Employee::create([
                'name' => [
                    'ar' => $employee['ar_name'],
                    'en' => $employee['en_name']
                ],
                'job' => [
                    'ar' => $employee['ar_job'],
                    'en' => $employee['en_job']
                ],
                'image' => $employee['image'],
                'branch_id' => $branch->id,
            ]);
        }
        return true;
    }
    // public function update()
    // {

    // }
    public function delete(array $data)
    {
        $deleteemployeeArray = Employee::whereIn('id', $data)->get();
        foreach($deleteemployeeArray as $employee){
            if (Storage::exists("public/$employee->image")) {
                Storage::delete("public/$employee->image");
            }
             $employee->delete();
        }
        return true;
    }

}
