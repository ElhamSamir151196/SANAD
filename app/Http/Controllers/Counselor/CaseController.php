<?php

namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Models\CaseNote;
use App\Models\User;
use App\Models\WellbeingCase;
use App\Notifications\NewWellbeingCase;
use Illuminate\Http\Request;

class CaseController extends Controller
{
    public function index()
    {
        $cases = WellbeingCase::where('counselor_id', auth()->id())
            ->with('student')
            ->latest()
            ->paginate(20);

        return view('counselor.cases.index', compact('cases'));
    }

    public function create()
    {
        $counselorId = auth()->id();
        $students = User::where('role', 'student')
            ->whereHas('relatedUsers', function ($query) use ($counselorId) {
                $query->where('related_user_id', $counselorId)
                    ->where('role', 'counselor');
            })
            ->get();

        $selectedStudent = request('student_id');

        return view('counselor.cases.create', compact('students', 'selectedStudent'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'  => 'required|exists:users,id',
            'type'        => 'required|in:academic,behavioral,emotional,social,bullying',
            'description' => 'required|string|min:10',
        ]);

        $case = WellbeingCase::create([
            'student_id'  => $request->student_id,
            'counselor_id'=> auth()->id(),
            'type'        => $request->type,
            'status'      => 'open',
            'description' => $request->description,
        ]);

        // Notify parents
        $student = User::find($request->student_id);
        $student->parents->each(fn($p) => $p->notify(new NewWellbeingCase($case)));

        return redirect()->route('counselor.cases.show', $case)->with('success', 'تم فتح الحالة بنجاح');
    }

    public function show(WellbeingCase $case)
    {
        $case->load('student', 'notes.counselor');

        return view('counselor.cases.show', compact('case'));
    }

    public function update(Request $request, WellbeingCase $case)
    {
        $request->validate([
            'status' => 'required|in:open,in_progress,resolved,closed',
        ]);

        $case->update(['status' => $request->status]);

        return back()->with('success', 'تم تحديث حالة الملف');
    }

    public function addNote(Request $request, WellbeingCase $case)
    {
        $request->validate([
            'note' => 'required|string|min:5',
        ]);

        CaseNote::create([
            'case_id'     => $case->id,
            'counselor_id'=> auth()->id(),
            'note'        => $request->note,
        ]);

        return back()->with('success', 'تمت إضافة الملاحظة');
    }
}