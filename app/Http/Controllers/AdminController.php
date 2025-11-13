<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public static function index()
    {
        $data = User::all();

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public static function storeData(Request $request)
    {
        $data = new User;
        $data->name = $request->name;
        $data->username = $request->username;
        $data->password = Hash::make($request->password);
        $data->main_admin = 1;
        $data->save();

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public static function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);
        $data = Auth::attempt($credentials);
        $account = User::where('username', $request->username)->first()->get();
        if ($data) {
            return response()->json([
                'status' => 'success',
                'data' => $data,
                'account' => $account,
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'data' => 'Akun tidak ditemukan',
            ]);
        }
    }
}
