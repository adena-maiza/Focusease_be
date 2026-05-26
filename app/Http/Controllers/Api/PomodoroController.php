<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PomodoroSetting;
use App\Models\StudySession;
use Illuminate\Http\Request;

class PomodoroController extends Controller
{
    public function getSettings(Request $request)
    {
        $settings = PomodoroSetting::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['focus_duration' => 25, 'break_duration' => 5]
        );

        return response()->json([
            'success' => true,
            'data' => $settings,
        ]);
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'focus_duration' => 'required|integer|min:1|max:60',
            'break_duration' => 'required|integer|min:1|max:30',
        ]);

        $settings = PomodoroSetting::updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'focus_duration' => $request->focus_duration,
                'break_duration' => $request->break_duration,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan pomodoro berhasil diupdate',
            'data' => $settings,
        ]);
    }

    public function startSession(Request $request)
    {
        $request->validate([
            'type' => 'required|in:alarm,pomodoro',
        ]);

        $session = StudySession::create([
            'user_id' => $request->user()->id,
            'type' => $request->type,
            'start_time' => now(),
            'status' => 'ongoing',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sesi belajar dimulai',
            'data' => $session,
        ], 201);
    }

    public function endSession(Request $request, $id)
    {
        $session = StudySession::where('user_id', $request->user()->id)->find($id);

        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi tidak ditemukan',
            ], 404);
        }

        $session->update([
            'end_time' => now(),
            'status' => 'completed',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sesi belajar selesai',
            'data' => $session,
        ]);
    }
}