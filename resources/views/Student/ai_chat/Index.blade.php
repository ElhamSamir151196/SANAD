@extends('layouts.student')

@section('content')
    <style>
        .chat-wrapper {
            display: flex;
            flex-direction: column;
            height: calc(100vh - 100px);
            max-width: 720px;
            margin: 0 auto;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(37, 99, 168, .15);
        }

        .chat-header {
            background: linear-gradient(135deg, #2563a8 0%, #2ec4b6 100%);
            color: #fff;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-shrink: 0;
        }

        .chat-header h2 {
            font-size: 1.05rem;
            margin: 0;
            font-weight: 700;
        }

        .chat-header small {
            font-size: .78rem;
            opacity: .88;
        }

        .bot-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .22);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
            border: 2px solid rgba(255, 255, 255, .4);
        }

        #endBtn {
            margin-right: auto;
            background: rgba(255, 255, 255, .18);
            border: 1.5px solid rgba(255, 255, 255, .55);
            color: #fff;
            border-radius: 20px;
            padding: 5px 14px;
            font-size: .8rem;
            cursor: pointer;
            transition: background .2s;
        }

        #endBtn:hover {
            background: rgba(255, 255, 255, .3);
        }

        .messages-area {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: .75rem;
            background: #f0f6ff;
        }

        .bubble {
            max-width: 75%;
            padding: .75rem 1.15rem;
            border-radius: 18px;
            font-size: .91rem;
            line-height: 1.65;
            word-break: break-word;
            animation: fadeIn .25s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .bubble.user {
            align-self: flex-end;
            background: linear-gradient(135deg, #2ec4b6, #56c994);
            color: #fff;
            border-radius: 18px 18px 4px 18px;
            box-shadow: 0 2px 10px rgba(46, 196, 182, .25);
        }

        .bubble.assistant {
            align-self: flex-start;
            background: #fff;
            color: #1e293b;
            border: 1.5px solid #d4e8f7;
            border-radius: 18px 18px 18px 4px;
            box-shadow: 0 2px 10px rgba(37, 99, 168, .08);
        }

        .typing-indicator {
            padding: .4rem 1.5rem;
            display: flex;
            gap: 5px;
            align-items: center;
            flex-shrink: 0;
            background: #f0f6ff;
        }

        .typing-indicator span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #2ec4b6;
            animation: bounce .9s infinite;
        }

        .typing-indicator span:nth-child(2) {
            animation-delay: .2s;
        }

        .typing-indicator span:nth-child(3) {
            animation-delay: .4s;
        }

        @keyframes bounce {

            0%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-8px);
            }
        }

        .chat-input-bar {
            padding: 1rem 1.2rem;
            background: #fff;
            border-top: 1px solid #dce8f5;
            display: flex;
            gap: .65rem;
            flex-shrink: 0;
        }

        .chat-input-bar input {
            flex: 1;
            border: 1.5px solid #cde2f5;
            border-radius: 25px;
            padding: .65rem 1.2rem;
            font-size: .9rem;
            outline: none;
            direction: rtl;
            font-family: inherit;
            transition: border-color .2s;
        }

        .chat-input-bar input:focus {
            border-color: #2ec4b6;
            box-shadow: 0 0 0 3px rgba(46, 196, 182, .1);
        }

        .chat-input-bar button {
            background: linear-gradient(135deg, #2563a8, #2ec4b6);
            color: #fff;
            border: none;
            border-radius: 25px;
            padding: .65rem 1.4rem;
            font-size: .9rem;
            cursor: pointer;
            transition: opacity .2s;
        }

        .chat-input-bar button:disabled {
            opacity: .6;
            cursor: not-allowed;
        }
    </style>

    <div class="chat-wrapper">
        {{-- Header --}}
        <div class="chat-header">
            <div class="bot-avatar">🤖</div>
            <div>
                <h2>سند — مساعدك الودي</h2>
                <small>تحدث معي عن يومك ومشاعرك 💚</small>
            </div>
            <button id="endBtn" onclick="endSession()">
                <i class="bi bi-stop-circle me-1"></i> إنهاء الجلسة
            </button>
        </div>

        {{-- Messages --}}
        <div id="messages" class="messages-area">
            @if ($messages->isEmpty())
                <div class="bubble assistant">
                    مرحباً {{ auth()->user()->name }} 👋 كيف حالك اليوم؟ أنا سند وأنا هنا لأسمعك 😊
                </div>
            @else
                @foreach ($messages as $msg)
                    <div class="bubble {{ $msg->role }}">{{ $msg->content }}</div>
                @endforeach
            @endif
        </div>

        {{-- Typing indicator --}}
        <div id="typing" class="typing-indicator" style="display:none">
            <span></span><span></span><span></span>
            <small class="text-muted me-2" style="font-size:.78rem">سند يكتب...</small>
        </div>

        {{-- Input bar --}}
        <div class="chat-input-bar">
            <button id="sendBtn" onclick="sendMessage()">إرسال ✈️</button>
            <input id="msgInput" type="text" placeholder="اكتب رسالتك هنا..." maxlength="500" />
        </div>
    </div>

    <script>
        const chatRoute = "{{ route('student.chat.send') }}";
        const endRoute = "{{ route('student.chat.end') }}";
        const csrfToken = "{{ csrf_token() }}";
        const messages = document.getElementById('messages');

        function scrollBottom() {
            messages.scrollTop = messages.scrollHeight;
        }
        scrollBottom();

        //window.addEventListener('beforeunload', endSession);

        async function sendMessage() {
            const input = document.getElementById('msgInput');
            const btn = document.getElementById('sendBtn');
            const text = input.value.trim();
            if (!text) return;

            appendBubble('user', text);
            input.value = '';
            btn.disabled = true;

            document.getElementById('typing').style.display = 'flex';
            scrollBottom();

            try {
                const res = await fetch(chatRoute, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        message: text
                    }),
                });
                const data = await res.json();
                document.getElementById('typing').style.display = 'none';
                if (data.reply) appendBubble('assistant', data.reply);
                else appendBubble('assistant', data.error || 'حدث خطأ، حاول مرة أخرى.');
            } catch {
                document.getElementById('typing').style.display = 'none';
                appendBubble('assistant', 'عذراً، حدث خطأ في الاتصال. حاول مرة أخرى.');
            }

            btn.disabled = false;
            scrollBottom();
        }
        async function endSession() {
            const btn = document.getElementById('endBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> جاري الإنهاء...';
            }

            try {
                const res = await fetch(endRoute, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: '{}',
                    keepalive: true,
                });
                const data = await res.json();

                // اعرضي النتيجة في الشات
                if (data.emotion) {
                    const emotionLabels = {
                        sad: 'حزن 😢',
                        anxious: 'قلق 😰',
                        angry: 'غضب 😠',
                        happy: 'سعادة 😄',
                        confused: 'ارتباك 😕',
                        neutral: 'محايد 😐',
                    };
                    appendBubble('assistant',
                        `تم تحليل محادثتنا 💙\nالمشاعر الغالبة: ${emotionLabels[data.emotion] ?? data.emotion}\n` +
                        ((['sad', 'anxious', 'angry', 'confused'].includes(data.emotion)) ?
                            'تم إرسال إشعار للمرشد وولي الأمر للاطمئنان عليك 🌟' :
                            'يسعدني إنك بخير! 😊')
                    );
                } else {
                    appendBubble('assistant', 'تمت الجلسة. أراك قريباً! 👋');
                }

            } catch (e) {
                appendBubble('assistant', 'حدث خطأ أثناء إنهاء الجلسة، حاول مرة أخرى.');
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-stop-circle me-1"></i> إنهاء الجلسة';
                }
                return;
            }

            // بعد ثانيتين وديه للـ dashboard
            if (btn) btn.innerHTML = '<i class="bi bi-check-circle me-1"></i> تمت الجلسة ✅';
            setTimeout(() => {
                window.location.href = "{{ route('student.dashboard') }}";
            }, 2000);
        }
        /*
        async function endSession() {
            await fetch(endRoute, {
                method:    'POST',
                headers:   { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body:      '{}',
                keepalive: true,
            });
        }*/

        function appendBubble(role, text) {
            const div = document.createElement('div');
            div.className = 'bubble ' + role;
            div.textContent = text;
            messages.appendChild(div);
            scrollBottom();
        }

        document.getElementById('msgInput').addEventListener('keypress', e => {
            if (e.key === 'Enter') sendMessage();
        });
    </script>
@endsection
