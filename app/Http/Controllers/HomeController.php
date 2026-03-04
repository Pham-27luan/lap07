<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $name = 'Nguyen Van A';
        $age = 20;
        $school = 'Đại học CNTT';

        return view('welcome', compact('name', 'age', 'school'));
    }
    public function multiplication($n)
{
    if (!is_numeric($n)) {
        return view('bangcuuchuong', [
            'error' => 'Vui lòng nhập số hợp lệ!'
        ]);
    }

    return view('bangcuuchuong', [
        'n' => $n
    ]);
}
}
