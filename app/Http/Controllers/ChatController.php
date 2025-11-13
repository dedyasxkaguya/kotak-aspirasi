<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public static function index()
    {
        $data = Chat::all();

        return response()->json([
            'status' => 'Success',
            'data' => $data,
        ]);
    }

    public static function storeData(Request $request)
    {
        $data = new Chat;
        $data->guru = $request->guru;
        $data->guru_id = $request->guru_id;
        $data->text = $request->text;
        $data->mapel = $request->mapel;
        $data->user_agent = $request->userAgent();
        $data->save();

        $teacher = Teacher::find($data->guru_id);
        if($teacher->msg_counts){
            $teacher->msg_counts = $teacher->msg_counts + 1;
        }else{
            $teacher->msg_counts = 1;
        }
        $teacher->update();

        return response()->json([
            'status' => 'success',
            'nama' => 'berhasil menambahkan '.$data->guru,
            'text' => $data->text,
            // 'guru' => $teacher->msg_counts,
        ]);
    }

    public static function updateData(Request $request)
    {
        $data = Chat::find($request->id);
        // $data->guru = $request->name;
        $data->text = $request->text;
        $data->mapel = $request->mapel;
        $data->update();

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public static function showDetail($id)
    {
        $data = Chat::find($id);

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public static function deleteData($id)
    {
        $data = Chat::findOrFail($id);
        $data->delete();

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public static function showAll($id)
    {
        $data = Chat::where('guru_id', $id)->get();

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }
}
