<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\testController;
class StudentController extends Controller
{
    public function index()
{
    return view('test'); // يقصد resources/views/test.blade.php
}
    public function list()
{
    return view('doctors.list'); // يقصد resources/views/test.blade.php
}
}
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class testController extends Controller
{
    public function showTest()
    {
        return view('test');
    }
}
