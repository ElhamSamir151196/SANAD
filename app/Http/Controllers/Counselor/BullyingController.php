<?php

namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Models\BullyingReport;
use Illuminate\Http\Request;

class BullyingController extends Controller
{
    public function index()
    {
        $reports = BullyingReport::with('reporter', 'reportedStudent')
            ->latest()
            ->paginate(20);

        return view('counselor.bullying.index', compact('reports'));
    }

    public function updateStatus(Request $request, BullyingReport $report)
    {
        $request->validate([
            'status' => 'required|in:pending,under_review,resolved',
        ]);

        $report->update(['status' => $request->status]);

        return back()->with('success', 'تم تحديث حالة البلاغ');
    }
}