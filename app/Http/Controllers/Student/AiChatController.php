<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AiChat;
use App\Models\AiChatMessage;
use App\Models\MoodCheckin;
use App\Notifications\AiChatEmotionAlert;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AiChatController extends Controller
{
    public function __construct(protected GeminiService $gemini)
    {}

    public function index()
    {
        $student = auth()->user();
        $chat    = AiChat::firstOrCreate(
            ['student_id' => $student->id, 'chat_date' => today()]
        );
        $messages = $chat->messages()->orderBy('created_at')->get();

        return view('student.ai_chat.index', compact('chat', 'messages'));
    }

    public function send(Request $request)
    {
        $request->validate(['message' => 'required|string|min:1|max:1000']);

        $student = auth()->user();
        $chat    = AiChat::firstOrCreate(
            ['student_id' => $student->id, 'chat_date' => today()]
        );

        AiChatMessage::create([
            'chat_id' => $chat->id,
            'role'    => 'user',
            'content' => $request->message,
        ]);

        $history = $chat->messages()
            ->orderBy('created_at')
            ->take(20)
            ->get()
            ->map(fn($m) => ['role' => $m->role, 'content' => $m->content])
            ->toArray();

        try {
            $result = $this->gemini->chat($history, $student->name);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'حدث خطأ. حاول مرة أخرى.'], 500);
        }

        $assistantMsg = AiChatMessage::create([
            'chat_id'      => $chat->id,
            'role'         => 'assistant',
            'content'      => $result['reply'],
            'emotion_tags' => $result['emotion_tags'],
        ]);

        $this->autoMoodCheckin($student, $result['emotion_tags']);

        return response()->json([
            'reply'      => $result['reply'],
            'created_at' => $assistantMsg->created_at->format('H:i'),
        ]);
    }

    public function endSession(Request $request)
    {
        $student = auth()->user();
        $chat    = AiChat::where('student_id', $student->id)
            ->whereDate('chat_date', today())
            ->first();

        if (! $chat ) {//|| $chat->alert_sent
            /*Log::info('EndSession: skipped', [
                'reason'  => ! $chat ? 'no chat found' : 'alert already sent',
                'student' => $student->name,
            ]);*/
            return response()->json(['status' => 'ok']);
        }

        $messages = $chat->messages()->get()->toArray();
        if (empty($messages)) {
            return response()->json(['status' => 'ok']);
        }

        try {
            $analysis = $this->gemini->analyzeConversationEmotions($messages);
        } catch (\Throwable $e) {
            Log::error('EndSession: Gemini failed', [
                'student' => $student->name,
                'error'   => $e->getMessage(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // ← ضيفي اللوج هنا
       /* Log::info('EndSession: analysis result', [
            'student'          => $student->name,
            'dominant_emotion' => $analysis['dominant_emotion'] ?? 'NULL',
            'scores'           => $analysis['scores'] ?? [],
            'counselors_count' => $student->counselors->count(),
            'parents_count'    => $student->parents->count(),
        ]);*/

        $chat->update([
            'dominant_emotion' => $analysis['dominant_emotion'] ?? 'neutral',
            'emotion_scores'   => $analysis['scores'] ?? [],
            'alert_sent'       => true,
        ]);

        $dominantEmotion  = $analysis['dominant_emotion'] ?? 'neutral';
        $negativeEmotions = ['sad', 'anxious', 'angry', 'confused'];

        if (in_array($dominantEmotion, $negativeEmotions)) {
            $student->counselors->each(
                fn($c) => $c->notify(new AiChatEmotionAlert($student, $chat, $dominantEmotion))
            );
            $student->parents->each(
                fn($p) => $p->notify(new AiChatEmotionAlert($student, $chat, $dominantEmotion))
            );
        }

        return response()->json(['status' => 'ok', 'emotion' => $dominantEmotion]);
    }

    private function autoMoodCheckin(object $student, array $emotionTags): void
    {
        if (empty($emotionTags)) {
            return;
        }

        $exists = MoodCheckin::where('student_id', $student->id)
            ->whereDate('checked_at', today())->exists();
        if ($exists) {
            return;
        }

        $moodMap = [
            'sad'      => 'sad',
            'anxious'  => 'anxious',
            'angry'    => 'angry',
            'happy'    => 'happy',
            'confused' => 'neutral',
        ];

        MoodCheckin::create([
            'student_id' => $student->id,
            'mood'       => $moodMap[$emotionTags[0]] ?? 'neutral',
            'note'       => 'تم تسجيله تلقائياً من محادثة سند',
            'checked_at' => now(),
        ]);
    }
}
