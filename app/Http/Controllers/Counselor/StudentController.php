<?php
namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Models\StudentRelation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index()
    {
        $counselorId = auth()->id();

        $search   = request('search');
        $students = User::where('role', 'student')
            ->whereHas('relatedUsers', function ($query) use ($counselorId) {
                $query->where('related_user_id', $counselorId)
                    ->where('role', 'counselor');
            })
            ->when($search, fn($q) => $q->where('name', 'like', "%$search%"))
            ->with(['moodCheckins' => fn($q) => $q->latest('checked_at')->take(1)])
            ->paginate(20);

        return view('counselor.students.index', compact('students', 'search'));
    }

    public function create()
    {
        return view('counselor.students.create');
    }

    /**
     * AJAX: search existing parents
     */
    public function searchParents(Request $request)
    {
        $q    = $request->get('q', '');
        $role = in_array($request->get('role'), ['parent', 'counselor'])
            ? $request->get('role')
            : 'parent';

        $users = User::where('role', $role)
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            })
            ->select('id', 'name', 'email', 'phone')
            ->limit(10)
            ->get();

        return response()->json($users);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'               => 'required|string|max:255',
            'email'              => 'required|email|unique:users',
            'password'           => 'required|min:8',
            'gender'             => 'required|in:male,female',
            'birth_date'         => 'required|date',
            'grade'              => 'required|string',
            'class_name'         => 'required|string',
            'parent_action'      => 'nullable|in:new,existing,none',
            'parent_name'        => 'required_if:parent_action,new|nullable|string',
            'parent_email'       => 'required_if:parent_action,new|nullable|email|unique:users,email',
            'parent_password'    => 'required_if:parent_action,new|nullable|min:8',
            'parent_phone'       => 'nullable|string',
            'existing_parent_id' => 'required_if:parent_action,existing|nullable|exists:users,id',
        ]);

        // Guard: counselors cannot create counselor accounts
        if (isset($request->role) && $request->role === 'counselor') {
            abort(403, 'لا يمكنك إنشاء حساب مرشد طلابي.');
        }

        try {
            DB::transaction(function () use ($request) {
                $student = User::create([
                    'name'       => $request->name,
                    'email'      => $request->email,
                    'password'   => bcrypt($request->password),
                    'role'       => 'student',
                    'gender'     => $request->gender,
                    'birth_date' => $request->birth_date,
                    'grade'      => $request->grade,
                    'class_name' => $request->class_name,
                    'is_active'  => true,
                ]);

                StudentRelation::create([
                    'student_id'      => $student->id,
                    'related_user_id' => auth()->id(),
                    'role'            => 'counselor',
                ]);

                if ($request->parent_action === 'new') {
                    $parent = User::create([
                        'name'      => $request->parent_name,
                        'email'     => $request->parent_email,
                        'password'  => bcrypt($request->parent_password),
                        'role'      => 'parent',
                        'phone'     => $request->parent_phone,
                        'is_active' => true,
                    ]);
                    StudentRelation::create([
                        'student_id'      => $student->id,
                        'related_user_id' => $parent->id,
                        'role'            => 'parent',
                    ]);
                } elseif ($request->parent_action === 'existing' && $request->existing_parent_id) {
                    $parentUser = User::where('id', $request->existing_parent_id)
                        ->where('role', 'parent')->firstOrFail();
                    StudentRelation::firstOrCreate([
                        'student_id'      => $student->id,
                        'related_user_id' => $parentUser->id,
                        'role'            => 'parent',
                    ]);
                }
            });
        } catch (\Throwable $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء الحفظ: ' . $e->getMessage())
                ->withInput();
        }

        return redirect()->route('counselor.students.index')->with('success', 'تم إضافة الطالب بنجاح');
    }

    public function show(User $student)
    {
        $moodHistory = $student->moodCheckins()->latest('checked_at')->take(10)->get();
        $cases       = $student->wellbeingCasesAsStudent()->latest()->get();
        $insights    = $student->aiInsights()->latest()->get();

        return view('counselor.students.show', compact('student', 'moodHistory', 'cases', 'insights'));
    }

    public function edit(User $student)
    {
        return view('counselor.students.edit', compact('student'));
    }

    public function update(Request $request, User $student)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'grade'      => 'required|string|max:100',
            'class_name' => 'required|string|max:100',
            'gender'     => 'required|in:male,female',
            'is_active'  => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active'); // Checkbox handling
        $student->update($validated);
        return back()->with('success', 'تم تحديث بيانات الطالب');
    }

    public function destroy(User $student)
    {
        $student->delete();
        return redirect()->route('counselor.students.index')->with('success', 'تم حذف الطالب');
    }

    // ── Relations management ──────────────────────────────────────────────

    public function manageRelations(User $student): View
    {
        abort_unless($student->counselors->contains(auth()->id()), 403);

        $linkedParents    = $student->parents;
        $linkedCounselors = $student->counselors;

        return view('counselor.students.relations', compact(
            'student', 'linkedParents', 'linkedCounselors'
        ));
    }

    public function updateRelations(Request $request, User $student): RedirectResponse
    {
        abort_unless($student->counselors->contains(auth()->id()), 403);

        $request->validate([
            'action'  => 'required|in:attach,detach',
            'user_id' => 'required|exists:users,id',
            'role'    => 'required|in:parent,counselor',
        ]);

        // Safety: always keep at least 1 counselor
        if ($request->action === 'detach' && $request->role === 'counselor') {
            $counselorCount = StudentRelation::where('student_id', $student->id)
                ->where('role', 'counselor')->count();
            if ($counselorCount <= 1) {
                return back()->withErrors(['error' => 'يجب أن يكون للطالب مرشد طلابي واحد على الأقل.']);
            }
        }

        $relatedUser = User::findOrFail($request->user_id);

        if ($request->action === 'attach') {
            StudentRelation::firstOrCreate([
                'student_id'      => $student->id,
                'related_user_id' => $relatedUser->id,
                'role'            => $request->role,
            ]);
        } else {
            StudentRelation::where('student_id', $student->id)
                ->where('related_user_id', $relatedUser->id)
                ->where('role', $request->role)
                ->delete();
        }

        return back()->with('success', 'تم تحديث العلاقات بنجاح');
    }

    /**
     * Create a brand-new parent account and immediately link them to the student.
     */
    public function storeNewParent(Request $request, User $student): RedirectResponse
    {
        // Verify counselor owns this student
        abort_unless($student->counselors->contains(auth()->id()), 403);

        $request->validate([
            'np_name'     => 'required|string|max:255',
            'np_email'    => 'required|email|unique:users,email',
            'np_password' => 'required|min:8',
            'np_phone'    => 'nullable|string|max:20',
        ], [
            'np_name.required'     => 'اسم ولي الأمر مطلوب',
            'np_email.required'    => 'البريد الإلكتروني مطلوب',
            'np_email.unique'      => 'البريد الإلكتروني مستخدم بالفعل',
            'np_password.required' => 'كلمة المرور مطلوبة',
            'np_password.min'      => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
        ]);

        try {
            DB::transaction(function () use ($request, $student) {
                $parent = User::create([
                    'name'      => $request->np_name,
                    'email'     => $request->np_email,
                    'password'  => bcrypt($request->np_password),
                    'role'      => 'parent',
                    'phone'     => $request->np_phone,
                    'is_active' => true,
                ]);

                StudentRelation::firstOrCreate([
                    'student_id'      => $student->id,
                    'related_user_id' => $parent->id,
                    'role'            => 'parent',
                ]);
            });
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء الإنشاء: ' . $e->getMessage());
        }

        return redirect(route('counselor.students.show', $student) . '#relations')
            ->with('success', 'تم إنشاء حساب ولي الأمر وربطه بالطالب بنجاح');
    }
}
