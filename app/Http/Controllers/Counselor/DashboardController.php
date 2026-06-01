<?php
namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Models\AiInsight;
use App\Models\BullyingReport;
use App\Models\MoodCheckin;
use App\Models\User;
use App\Models\WellbeingCase;

class DashboardController extends Controller
{
    public function index()
    {
        $counselorId = auth()->id();

        $students = User::where('role', 'student')
            ->whereHas('relatedUsers', function ($query) use ($counselorId) {
                $query->where('related_user_id', $counselorId)
                    ->where('role', 'counselor');
            })
            ->with('moodCheckins')
            ->get();

        $totalStudents = $students->count();
        $activeStudents = $students->where('is_active', true)->count();
        $openCases      = WellbeingCase::where('counselor_id', $counselorId)->where('status', 'open')->count();
        $pendingReports = BullyingReport::where('status', 'pending')->count();

        $studentIds = $students->pluck('id');

        $recentInsights = AiInsight::whereIn('student_id', $studentIds)
            ->where('type', 'warning')
            ->latest()
            //->take(10)
            ->with('student')
            ->get();

        $recentCases = WellbeingCase::where('counselor_id', $counselorId)
            ->where('status', 'open')
            ->latest()
            //->take(10)
            ->with('student')
            ->get();

        $moodTrend = json_encode(
            MoodCheckin::whereIn('student_id', $studentIds)
                ->where('checked_at', '>=', now()->subDays(7))
                ->selectRaw('DATE(checked_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
        );

        $moodDistribution = json_encode(
            MoodCheckin::whereIn('student_id', $studentIds)
                ->selectRaw('mood, COUNT(*) as count')
                ->groupBy('mood')
                ->get()
        );

        return view('counselor.dashboard', compact(
            'students', 'totalStudents', 'activeStudents',
            'openCases', 'pendingReports',
            'recentInsights', 'recentCases',
            'moodTrend', 'moodDistribution'
        ));
    }
}
