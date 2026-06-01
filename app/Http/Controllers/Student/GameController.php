<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GameController extends Controller
{
    //
    public function index()
    {
        return view('student.games.index');
    }

    public function index_kid()
    {
        return view('student.games.index_kid');
    }
}
