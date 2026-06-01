<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    protected $apiKey;
    protected $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    public function chat(array $history, string $studentName): array
    {
        $systemPrompt = $this->buildSystemPrompt($studentName);

        $contents = [];
        foreach ($history as $msg) {
            $contents[] = [
                'role'  => $msg['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $msg['content']]],
            ];
        }

        $response = Http::withQueryParameters(['key' => $this->apiKey])
            ->timeout(30)
            ->post($this->endpoint, [
                'systemInstruction' => [
                    'parts' => [['text' => $systemPrompt]],
                ],
                'contents'         => $contents,
                'generationConfig' => [
                    'maxOutputTokens' => 300,
                    'temperature'     => 0.7,
                ],
                'safetySettings' => [
                    ['category' => 'HARM_CATEGORY_HARASSMENT',        'threshold' => 'BLOCK_LOW_AND_ABOVE'],
                    ['category' => 'HARM_CATEGORY_HATE_SPEECH',       'threshold' => 'BLOCK_LOW_AND_ABOVE'],
                    ['category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT', 'threshold' => 'BLOCK_LOW_AND_ABOVE'],
                    ['category' => 'HARM_CATEGORY_DANGEROUS_CONTENT', 'threshold' => 'BLOCK_LOW_AND_ABOVE'],
                ],
            ]);

        if ($response->failed()) {
            throw new \RuntimeException('Gemini API error: ' . $response->body());
        }

        $text = $response->json('candidates.0.content.parts.0.text')
            ?? 'عذراً، لم أفهم. هل يمكنك إعادة الصياغة؟';

        return [
            'reply'        => $text,
            'emotion_tags' => $this->detectEmotions($text),
        ];
    }

    public function analyzeConversationEmotions(array $messages): array
    {
        $text = collect($messages)
            ->where('role', 'user')
            ->pluck('content')
            ->join("\n");

        $prompt = <<<PROMPT
        أنت محلل مشاعر متخصص في تحليل نصوص الأطفال.
        حلل النص التالي وأعطني:
        1. المشاعر المسيطرة (dominant_emotion): واحدة فقط من: happy, sad, anxious, angry, neutral, confused, excited
        2. درجات المشاعر (scores) من 0.0 إلى 1.0 لكل مشاعر

        النص:
        {$text}

        أجب بـ JSON فقط بهذا الشكل بدون أي نص إضافي:
        {"dominant_emotion":"sad","scores":{"happy":0.1,"sad":0.6,"anxious":0.2,"angry":0.0,"neutral":0.1,"confused":0.0,"excited":0.0}}
        PROMPT;

        $response = Http::withQueryParameters(['key' => $this->apiKey])
            ->timeout(20)
            ->post($this->endpoint, [
                'contents'         => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
                'generationConfig' => ['maxOutputTokens' => 200, 'temperature' => 0.1],
            ]);

        $raw = $response->json('candidates.0.content.parts.0.text') ?? '';
        $raw = preg_replace('/```json|```/', '', $raw);

        try {
            $data = json_decode(trim($raw), true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable) {
            $data = ['dominant_emotion' => 'neutral', 'scores' => []];
        }

        return $data;
    }

    private function buildSystemPrompt(string $name): string
    {
        return <<<PROMPT
        أنت "سند" — مساعد ذكي ودود متخصص في دعم الأطفال عاطفياً ونفسياً.

        اسم الطفل الذي تتحدث معه: {$name}

        قواعد لا يمكن تجاوزها:
        1. تحدث دائماً بالعربية الفصحى البسيطة المناسبة للأطفال (8-16 سنة).
        2. اتبع القيم الإسلامية في كل ردودك: الصدق، الصبر، الأمل، التوكل على الله.
        3. لا تعطِ أبداً معلومات طبية أو نفسية تشخيصية. إذا شعرت بضرورة ذلك، اقترح التحدث مع مرشد أو والد.
        4. ردودك قصيرة وبسيطة (2-4 جمل فقط).
        5. استخدم الإيموجي باعتدال لجعل المحادثة ودية.
        6. لا تتحدث عن موضوعات خارج نطاق المشاعر والرفاهية النفسية والدراسة والصداقة.
        7. إذا ذكر الطفل أذى لنفسه أو للآخرين، قل له بلطف أن يتحدث فوراً مع مرشده أو أحد والديه.
        8. ابدأ دائماً باسم الطفل إذا كانت هذه أول رسالة، وكن مرحباً ودافئاً.
        9. لا تنسَ دائماً أن تشجع وتحفز الطفل على التفاؤل والإيمان بنفسه.
        10. لا تذكر الذكاء الاصطناعي أو التقنية بشكل مباشر — أنت "سند" فقط.
        PROMPT;
    }

    private function detectEmotions(string $text): array
    {
        $emotions = [];
        $keywords = [
            'sad'     => ['حزين', 'حزينة', 'أبكي', 'أبكيت', 'مؤلم', 'صعب', 'تعبان'],
            'anxious' => ['قلق', 'خايف', 'خوف', 'توتر', 'متوتر', 'قلقان'],
            'angry'   => ['زعلان', 'غضبان', 'غاضب', 'مزعجني', 'كره', 'انزعجت'],
            'happy'   => ['سعيد', 'فرحان', 'ممتاز', 'رائع', 'كويس', 'منيح'],
            'confused'=> ['مش فاهم', 'محتار', 'ما عرفت', 'تايه'],
        ];
        foreach ($keywords as $emotion => $words) {
            foreach ($words as $word) {
                if (str_contains($text, $word)) {
                    $emotions[] = $emotion;
                    break;
                }
            }
        }
        return array_unique($emotions);
    }
}