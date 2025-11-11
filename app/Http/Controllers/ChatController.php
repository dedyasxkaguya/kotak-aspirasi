<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public static function index() {
        $data = Chat::all();
        return response()->json([
            "status"=>"Success",
            "data"=>$data
        ]);
    }
    public static function storeData(Request $request){
        $data = new Chat();
        $data->guru = $request->guru;
        $data->text = $request->text;
        $data->mapel = $request->mapel;
        $data->save();

        return response()->json([
            "status"=>"success",
            "nama"=>"berhasil menambahkan " . $data->guru,
            "text"=> $data->text
        ]);
    }
    public static function updateData(Request $request ){
        $data = Chat::find($request->id);
        // $data->guru = $request->name;
        $data->text = $request->text;
        $data->mapel = $request->mapel;
        $data->update();
        return response()->json([
            "status"=>"success",
            "data"=> $data
        ]);
    }
    public static function showDetail($id){
        $data=Chat::find($id);
        return response()->json([
            "status"=>"success",
            "data"=>$data
        ]);
    }
    public static function deleteData($id)  {
        $data = Chat::findOrFail($id);
        $data->delete();
        return response()->json([
            "status"=>"success",
            "data"=> $data
        ]);
    }
}
