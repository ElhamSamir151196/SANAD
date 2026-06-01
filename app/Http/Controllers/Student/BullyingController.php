<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\BullyingReport;
use App\Notifications\BullyingReportSubmitted;
use Illuminate\Http\Request;

class BullyingController extends Controller
{
    public function create()
    {
        return view('student.bullying.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|min:10',
        ]);

        $report = BullyingReport::create([
            'reporter_id'         => auth()->id(),
            'reported_student_id' => auth()->id(), // anonymous; counselor investigates
            'description'         => $request->description,
            'status'              => 'pending',
        ]);

        // Notify counselors
        auth()->user()->counselors->each(
            fn($c) => $c->notify(new BullyingReportSubmitted($report))
        );

        return redirect()->route('student.dashboard')
            ->with('success', 'تم إرسال البلاغ بسرية تامة ✅');
    }
}