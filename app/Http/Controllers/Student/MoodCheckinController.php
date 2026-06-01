<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AiInsight;
use App\Models\MoodCheckin;
use Illuminate\Http\Request;

class MoodCheckinController extends Controller
{
    public function create()
    {
        $today = MoodCheckin::where('student_id', auth()->id())
            ->whereDate('checked_at', today())
            ->exists();

        if ($today) {
            return redirect()->route('student.mood.history')
                ->with('info', 'سجّلت مزاجك اليوم بالفعل 😊');
        }

        return view('student.mood.checkin');
    }

    public function store(Request $request)
    {
        $request->validate([
            'mood' => 'required|in:happy,good,neutral,sad,anxious,angry',
            'note' => 'nullable|string|max:500',
        ]);

        MoodCheckin::create([
            'student_id' => auth()->id(),
            'mood'       => $request->mood,
            'note'       => $request->note,
            'checked_at' => now(),
        ]);

        AiInsight::checkAndGenerate(auth()->user());

        return redirect()->route('student.dashboard')->with('success', 'تم تسجيل مزاجك ✅');
    }

    public function history()
    {
        $checkins = MoodCheckin::where('student_id', auth()->id())
            ->latest('checked_at')
            ->take(30)
            ->get();

        $chartData = json_encode(
            $checkins->map(fn($c) => [
                'date'  => $c->checked_at->format('Y-m-d'),
                'value' => MoodCheckin::moodValues()[$c->mood] ?? 3,
                'mood'  => $c->mood,
            ])
        );

        return view('student.mood.history', compact('checkins', 'chartData'));
    }
}