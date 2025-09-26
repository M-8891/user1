<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function add()
    {
        return view('admin/manager/add');
    }

    public function index()
    {
        return view('admin/manager/index');
    }

    public function edit()
    {
        return view('admin/manager/edit');
    }
}
