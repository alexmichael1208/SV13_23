<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeModel extends Model
{
    protected $table = 'EmployeeTbl';
    protected $primaryKey = 'empid';
    public $timestamps = false;

    protected $fillable = [ 
        'employeename',
        'code',
        'gender',
        'positionid'
    ];
}
