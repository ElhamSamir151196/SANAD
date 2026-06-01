<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MoodCheckin;

class DashboardController extends Controller
{
    public function index()
    {
        $student      = auth()->user();
        $todayCheckin = MoodCheckin::where('student_id', $student->id)
            ->whereDate('checked_at', today())
            ->first();

        $moodWeek = json_encode(
            MoodCheckin::where('student_id', $student->id)
                ->where('checked_at', '>=', now()->subDays(7))
                ->latest('checked_at')
                ->get()
                ->map(fn($c) => [
                    'date'  => $c->checked_at->format('d/m'),
                    'value' => MoodCheckin::moodValues()[$c->mood] ?? 3,
                    'mood'  => $c->mood,
                ])
        );

       /* $quotes = [
            'كل يوم هو فرصة جديدة لتكون أفضل مما كنت عليه بالأمس.',
            'الصعوبات التي تواجهها اليوم تصنع قوتك في الغد.',
            'أنت أقوى مما تعتقد، وأذكى مما تتخيل.',
            'ابتسامتك سلاحك، وإرادتك طريقك.',
            'لا تقارن نفسك بالآخرين، قارن نفسك بمن كنت بالأمس.',
        ];*/

        //$quote = $quotes[array_rand($quotes)];

        $quotes = __('app.quotes');
        $quote  = is_array($quotes) ? $quotes[array_rand($quotes)] : $quotes;
 


        return view('student.dashboard', compact('student', 'todayCheckin', 'moodWeek', 'quote'));
    }
}