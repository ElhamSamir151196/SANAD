<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\WellbeingCase;
use App\Notifications\NewWellbeingCase;
use Illuminate\Http\Request;

class HelpController extends Controller
{
    public function create()
    {
        return view('student.help.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'note' => 'required|string|min:5',
        ]);

        $counselor = auth()->user()->counselors->first();

        if (! $counselor) {
            return back()->with('error', 'لا يوجد مرشد مرتبط بحسابك. تواصل مع الإدارة.');
        }

        $case = WellbeingCase::create([
            'student_id'   => auth()->id(),
            'counselor_id' => $counselor->id,
            'type'         => 'emotional',
            'status'       => 'open',
            'description'  => $request->note,
        ]);

        auth()->user()->counselors->each(
            fn($c) => $c->notify(new NewWellbeingCase($case))
        );

        return redirect()->route('student.dashboard')
            ->with('success', 'تم إرسال طلبك للمرشد ✅');
    }
}