<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public static function index(){
        $data = Teacher::all();
        $csrf = csrf_token();
        return response()->json([
            "status"=>"success",
            "data"=>$data,
            "token"=>$csrf
        ]);
    }
    public static function showDetail($id)  {
        $data = Teacher::findOrFail($id);
        return response()->json([
            "status"=>"success",
            "data"=>$data
        ],200);
    }
}
