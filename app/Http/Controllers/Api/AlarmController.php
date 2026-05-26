<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alarm;
use Illuminate\Http\Request;

class AlarmController extends Controller
{
    public function index(Request $request)
    {
        $alarms = Alarm::where('user_id', $request->user()->id)->get();

        return response()->json([
            'success' => true,
            'data' => $alarms,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'time' => 'required',
            'label' => 'nullable|string',
        ]);

        $alarm = Alarm::create([
            'user_id' => $request->user()->id,
            'time' => $request->time,
            'label' => $request->label,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Alarm berhasil dibuat',
            'data' => $alarm,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $alarm = Alarm::where('user_id', $request->user()->id)->find($id);

        if (!$alarm) {
            return response()->json([
                'success' => false,
                'message' => 'Alarm tidak ditemukan',
            ], 404);
        }

        $alarm->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Alarm berhasil diupdate',
            'data' => $alarm,
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $alarm = Alarm::where('user_id', $request->user()->id)->find($id);

        if (!$alarm) {
            return response()->json([
                'success' => false,
                'message' => 'Alarm tidak ditemukan',
            ], 404);
        }

        $alarm->delete();

        return response()->json([
            'success' => true,
            'message' => 'Alarm berhasil dihapus',
        ]);
    }
}