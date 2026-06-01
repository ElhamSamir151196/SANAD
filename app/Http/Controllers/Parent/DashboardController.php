<?php
namespace App\Http\Controllers\Parent;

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
        $parentId = auth()->id();

        // جلب أطفال ولي الأمر
        $children = auth()->user()->studentChildren()
            ->with(['moodCheckins', 'aiInsights', 'wellbeingCasesAsStudent'])
            ->get();

        $totalChildren  = $children->count();
        $activeChildren = $children->where('is_active', true)->count();
        $childrenIds    = $children->pluck('id');

        // الحالات المفتوحة لأطفاله
        $openCases = WellbeingCase::whereIn('student_id', $childrenIds)
            ->where('status', 'open')
            ->count();

        // تقارير التنمر المتعلقة بأطفاله
        $bullyingReports = BullyingReport::whereIn('reported_student_id', $childrenIds)
            ->orWhereIn('reporter_id', $childrenIds)
            ->count();

        // آخر تنبيهات الذكاء الاصطناعي
        $recentInsights = AiInsight::whereIn('student_id', $childrenIds)
            ->where('type', 'warning')
            ->latest()
            ->with('student')
            ->get();

        // آخر الحالات المفتوحة
        $recentCases = WellbeingCase::whereIn('student_id', $childrenIds)
            ->where('status', 'open')
            ->latest()
            ->with('student')
            ->get();

        // بيانات المزاج - آخر 7 أيام
        $moodTrend = json_encode(
            MoodCheckin::whereIn('student_id', $childrenIds)
                ->where('checked_at', '>=', now()->subDays(7))
                ->selectRaw('DATE(checked_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
        );

        // توزيع المزاج
        $moodDistribution = json_encode(
            MoodCheckin::whereIn('student_id', $childrenIds)
                ->selectRaw('mood, COUNT(*) as count')
                ->groupBy('mood')
                ->get()
        );

        // بيانات كل طفل بشكل منفصل (للكروت الفردية)
        $childrenDetails = $children->map(function ($child) {
            $lastMood = $child->moodCheckins->sortByDesc('checked_at')->first();
            return [
                'id'         => $child->id,
                'name'       => $child->name,
                'grade'      => $child->grade,
                'class_name' => $child->class_name,
                'is_active'  => $child->is_active,
                'avatar'     => $child->avatar,
                'last_mood'  => $lastMood?->mood ?? null,
                'open_cases' => $child->wellbeingCasesAsStudent->where('status', 'open')->count(),
                'insights'   => $child->aiInsights->where('type', 'warning')->count(),
            ];
        });

        return view('Parent.dashboard1', compact(
            'children', 'totalChildren', 'activeChildren',
            'openCases', 'bullyingReports',
            'recentInsights', 'recentCases',
            'moodTrend', 'moodDistribution',
            'childrenDetails'
        ));
    }

    public function children()
{
    $children = auth()->user()->studentChildren()
        ->with(['moodCheckins', 'aiInsights', 'wellbeingCasesAsStudent'])
        ->get();

    $childrenDetails = $children->map(function ($child) {
        $lastMood = $child->moodCheckins->sortByDesc('checked_at')->first();

        $moodTrend = MoodCheckin::where('student_id', $child->id)
            ->where('checked_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(checked_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'id'         => $child->id,
            'name'       => $child->name,
            'grade'      => $child->grade,
            'class_name' => $child->class_name,
            'is_active'  => $child->is_active,
            'avatar'     => $child->avatar,
            'last_mood'  => $lastMood?->mood ?? null,
            'open_cases' => $child->wellbeingCasesAsStudent->where('status', 'open')->count(),
            'insights'   => $child->aiInsights->where('type', 'warning')->count(),
            'mood_trend' => $moodTrend,
        ];
    });

    // جلب أطفال ولي الأمر
        $children = auth()->user()->studentChildren()
            ->with(['moodCheckins', 'aiInsights', 'wellbeingCasesAsStudent'])
            ->get();

        $totalChildren  = $children->count();

    return view('parent.child.index', compact('childrenDetails', 'totalChildren'));
}

    public function showChild(string $id)
    {
        $student = User::findOrFail($id);
        
        abort_if(! auth()->user()->studentChildren->contains($student->id), 403);

        $moodHistory = $student->moodCheckins()->latest('checked_at')->take(30)->get();
        $cases       = $student->wellbeingCasesAsStudent()->latest()->get();
        $insights    = $student->aiInsights()->latest()->get();

        return view('parent.child.show', compact('student', 'moodHistory', 'cases', 'insights'));
    }

    public function alerts()
    {
        
        $parentId = auth()->id();
        // جلب أطفال ولي الأمر
        $children = auth()->user()->studentChildren()
            ->with(['moodCheckins', 'aiInsights', 'wellbeingCasesAsStudent'])
            ->get();
       
        $childrenIds    = $children->pluck('id');

        // آخر تنبيهات الذكاء الاصطناعي
        $recentInsights = AiInsight::whereIn('student_id', $childrenIds)
            ->where('type', 'warning')
            ->latest()
            ->with('student')
            ->get();

        // آخر الحالات المفتوحة
        $recentCases = WellbeingCase::whereIn('student_id', $childrenIds)
            ->where('status', 'open')
            ->latest()
            ->with('student')
            ->get();


        return view('parent.alerts', compact('recentInsights', 'recentCases'));
    }
}
