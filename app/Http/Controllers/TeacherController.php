<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public static function index(){
        $data = Teacher::all();
        return response()->json([
            "status"=>"success",
            "data"=>$data
        ]);
    }
}
