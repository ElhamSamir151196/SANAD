@extends('layouts.student')

@section('content')

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        .page {
            background: linear-gradient(160deg, #e8f5e9 0%, #e3f2fd 50%, #e8f5e9 100%);
            min-height: 100vh;
            padding: 0 0 40px;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            direction: ltr
        }

        .hero {
            text-align: center;
            padding: 28px 20px 18px
        }

        .hero-bubble {
            display: inline-block;
            background: #fff;
            border-radius: 50px;
            padding: 8px 22px;
            font-size: 13px;
            color: #5c9e6e;
            font-weight: 700;
            border: 2px solid #a5d6a7;
            margin-bottom: 10px;
            position: relative
        }

        .hero-bubble::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 30px;
            border: 6px solid transparent;
            border-top-color: #a5d6a7
        }

        .hero h1 {
            font-size: 22px;
            font-weight: 700;
            color: #2e7d32;
            margin-bottom: 4px
        }

        .hero p {
            font-size: 13px;
            color: #64b5f6;
            font-weight: 600
        }

        .filter-row {
            display: flex;
            gap: 8px;
            padding: 4px 14px 12px;
            flex-wrap: wrap;
            justify-content: center
        }

        .chip {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            border: 2px solid #a5d6a7;
            background: #fff;
            color: #388e3c;
            cursor: pointer;
            transition: all .2s;
            font-weight: 600;
            white-space: nowrap
        }

        .chip.on {
            background: #a5d6a7;
            color: #1b5e20;
            border-color: #66bb6a
        }

        .sec {
            font-size: 12px;
            color: #81c784;
            padding: 8px 18px 10px;
            font-weight: 700;
            letter-spacing: .07em;
            text-align: center;
            text-transform: uppercase
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            padding: 0 16px
        }

        .circle-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            cursor: pointer
        }

        .circle {
            width: 80%;
            aspect-ratio: 1/1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            transition: transform .25s cubic-bezier(.34, 1.56, .64, 1), box-shadow .25s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .1)
        }

        .circle:hover {
            transform: scale(1.08) rotate(-2deg);
            box-shadow: 0 10px 28px rgba(0, 0, 0, .18)
        }

        .circle:active {
            transform: scale(.95)
        }

        .circle svg {
            width: 68%;
            height: 68%;
            transition: transform .3s
        }

        .circle:hover svg {
            transform: scale(1.12) rotate(4deg)
        }

        .label {
            font-size: 11px;
            font-weight: 700;
            color: #2e7d32;
            text-align: center;
            line-height: 1.3
        }

        .badge {
            position: absolute;
            top: 6px;
            right: 6px;
            font-size: 9px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 8px;
            background: rgba(255, 255, 255, .88);
            color: #388e3c;
            border: 1px solid #a5d6a7
        }

        .coming {
            opacity: .45;
            pointer-events: none
        }

        .coming .circle::after {
            content: 'coming soon';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
            color: #fff;
            background: rgba(100, 160, 100, .45);
            text-transform: uppercase;
            letter-spacing: .05em
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-5px)
            }
        }

        @keyframes spin {
            from {
                transform: rotate(0deg)
            }

            to {
                transform: rotate(360deg)
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1)
            }

            50% {
                transform: scale(1.06)
            }
        }

        @keyframes wiggle {

            0%,
            100% {
                transform: rotate(0)
            }

            25% {
                transform: rotate(-8deg)
            }

            75% {
                transform: rotate(8deg)
            }
        }

        @media(prefers-reduced-motion:no-preference) {
            .circle-wrap:hover .anim-float svg {
                animation: float .8s ease-in-out infinite
            }

            .circle-wrap:hover .anim-spin .spin-el {
                animation: spin 1.2s linear infinite
            }

            .circle-wrap:hover .anim-pulse svg {
                animation: pulse .6s ease-in-out infinite
            }

            .circle-wrap:hover .anim-wiggle svg {
                animation: wiggle .5s ease-in-out infinite
            }
        }
    </style>

    <div class="page">
        <div class="hero">
            <div class="hero-bubble">What can I do?</div>
            <h1>Calm Corner</h1>
            <p>Play, relax, and feel better 🌈</p>
        </div>

        <div class="filter-row">
            <div class="chip on" onclick="fil(this,'all')">All</div>
            <div class="chip" onclick="fil(this,'sm')">Little ones</div>
            <div class="chip" onclick="fil(this,'lg')">Older kids</div>
            <div class="chip" onclick="fil(this,'calm')">Calming</div>
            <div class="chip" onclick="fil(this,'fun')">Fun</div>
        </div>

        <div class="sec">I can...</div>
        <div class="grid">

            <!-- Bubble Breathing -->
            <div class="circle-wrap anim-float" data-age="all" data-tag="calm">
                <div class="circle" style="background:#b2dfdb">
                    <div class="badge">Calming</div>
                    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="40" cy="44" r="22" fill="#e0f7fa" stroke="#80cbc4" stroke-width="2.5" />
                        <circle cx="40" cy="44" r="14" fill="#b2ebf2" stroke="#4dd0e1" stroke-width="1.5" />
                        <circle cx="40" cy="44" r="7" fill="#e0f7fa" stroke="#00bcd4" stroke-width="1.5" />
                        <circle cx="32" cy="36" r="3" fill="white" opacity=".7" />
                        <path d="M37 18 Q40 12 43 18" stroke="#80cbc4" stroke-width="2" stroke-linecap="round"
                            fill="none" />
                    </svg>
                </div>
                <div class="label">Bubble Breathing</div>
            </div>

            <!-- Hug a Teddy -->
            <div class="circle-wrap anim-pulse" data-age="sm" data-tag="calm">
                <div class="circle" style="background:#d7ccc8">
                    <div class="badge">Little ones</div>
                    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <ellipse cx="40" cy="50" rx="18" ry="20" fill="#bcaaa4" stroke="#8d6e63"
                            stroke-width="2" />
                        <circle cx="40" cy="28" r="13" fill="#d7ccc8" stroke="#8d6e63" stroke-width="2" />
                        <circle cx="34" cy="26" r="2.5" fill="#5d4037" />
                        <circle cx="46" cy="26" r="2.5" fill="#5d4037" />
                        <ellipse cx="40" cy="31" rx="4" ry="2.5" fill="#ef9a9a"
                            opacity=".6" />
                        <ellipse cx="28" cy="18" rx="6" ry="5" fill="#d7ccc8" stroke="#8d6e63"
                            stroke-width="2" />
                        <ellipse cx="52" cy="18" rx="6" ry="5" fill="#d7ccc8" stroke="#8d6e63"
                            stroke-width="2" />
                        <ellipse cx="26" cy="52" rx="8" ry="5" fill="#bcaaa4"
                            stroke="#8d6e63" stroke-width="1.5" transform="rotate(-30 26 52)" />
                        <ellipse cx="54" cy="52" rx="8" ry="5" fill="#bcaaa4"
                            stroke="#8d6e63" stroke-width="1.5" transform="rotate(30 54 52)" />
                    </svg>
                </div>
                <div class="label">Hug a Teddy</div>
            </div>

            <!-- Read a Book -->
            <div class="circle-wrap anim-wiggle" data-age="lg" data-tag="calm">
                <div class="circle" style="background:#c8e6c9">
                    <div class="badge">Older kids</div>
                    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="16" y="30" width="48" height="34" rx="4" fill="#81c784"
                            stroke="#388e3c" stroke-width="2" />
                        <rect x="16" y="30" width="24" height="34" rx="4" fill="#a5d6a7"
                            stroke="#388e3c" stroke-width="2" />
                        <line x1="40" y1="30" x2="40" y2="64" stroke="#388e3c"
                            stroke-width="2" />
                        <rect x="21" y="38" width="14" height="2.5" rx="1" fill="#fff"
                            opacity=".7" />
                        <rect x="21" y="44" width="10" height="2.5" rx="1" fill="#fff"
                            opacity=".7" />
                        <rect x="21" y="50" width="12" height="2.5" rx="1" fill="#fff"
                            opacity=".7" />
                        <rect x="45" y="38" width="14" height="2.5" rx="1" fill="#fff"
                            opacity=".7" />
                        <rect x="45" y="44" width="10" height="2.5" rx="1" fill="#fff"
                            opacity=".7" />
                        <ellipse cx="40" cy="26" rx="5" ry="6" fill="#ffcc80"
                            stroke="#f57c00" stroke-width="1.5" />
                        <circle cx="37" cy="24" r="1.5" fill="#5d4037" />
                        <circle cx="43" cy="24" r="1.5" fill="#5d4037" />
                        <path d="M37 28 Q40 30 43 28" stroke="#ef9a9a" stroke-width="1.5" stroke-linecap="round"
                            fill="none" />
                    </svg>
                </div>
                <div class="label">Read a Book</div>
            </div>

            <!-- Pop It -->
            <div class="circle-wrap anim-pulse" data-age="sm" data-tag="fun">
                <div class="circle" style="background:#c5cae9">
                    <div class="badge">Fun</div>
                    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 40 Q20 20 40 20 Q60 20 60 40 Q60 55 40 58 Q20 55 20 40Z" fill="#ef9a9a"
                            stroke="#e53935" stroke-width="2" />
                        <circle cx="30" cy="35" r="5" fill="#fff176" stroke="#f9a825"
                            stroke-width="1.5" />
                        <circle cx="40" cy="32" r="5" fill="#80cbc4" stroke="#00897b"
                            stroke-width="1.5" />
                        <circle cx="50" cy="35" r="5" fill="#ce93d8" stroke="#8e24aa"
                            stroke-width="1.5" />
                        <circle cx="34" cy="45" r="5" fill="#a5d6a7" stroke="#388e3c"
                            stroke-width="1.5" />
                        <circle cx="46" cy="45" r="5" fill="#ffcc80" stroke="#f57c00"
                            stroke-width="1.5" />
                        <circle cx="30" cy="35" r="2" fill="#f9a825" opacity=".5" />
                        <circle cx="40" cy="32" r="2" fill="#00897b" opacity=".5" />
                        <circle cx="50" cy="35" r="2" fill="#8e24aa" opacity=".5" />
                    </svg>
                </div>
                <div class="label">Pop It!</div>
            </div>

            <!-- Rainbow Breaths -->
            <div class="circle-wrap anim-float" data-age="all" data-tag="calm">
                <div class="circle" style="background:#e8eaf6">
                    <div class="badge">New</div>
                    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <ellipse cx="40" cy="62" rx="16" ry="6" fill="#b3e5fc"
                            opacity=".5" />
                        <ellipse cx="28" cy="62" rx="7" ry="5" fill="#e1f5fe" />
                        <ellipse cx="52" cy="62" rx="7" ry="5" fill="#e1f5fe" />
                        <path d="M18 55 Q18 28 40 28 Q62 28 62 55" stroke="#ef5350" stroke-width="4"
                            stroke-linecap="round" fill="none" />
                        <path d="M22 55 Q22 32 40 32 Q58 32 58 55" stroke="#ff9800" stroke-width="4"
                            stroke-linecap="round" fill="none" />
                        <path d="M26 55 Q26 36 40 36 Q54 36 54 55" stroke="#ffeb3b" stroke-width="4"
                            stroke-linecap="round" fill="none" />
                        <path d="M30 55 Q30 40 40 40 Q50 40 50 55" stroke="#66bb6a" stroke-width="4"
                            stroke-linecap="round" fill="none" />
                        <path d="M34 55 Q34 44 40 44 Q46 44 46 55" stroke="#42a5f5" stroke-width="4"
                            stroke-linecap="round" fill="none" />
                        <path d="M38 55 Q38 48 40 48 Q42 48 42 55" stroke="#ab47bc" stroke-width="4"
                            stroke-linecap="round" fill="none" />
                    </svg>
                </div>
                <div class="label">Rainbow Breaths</div>
            </div>

            <!-- Do a Puzzle -->
            <div class="circle-wrap anim-wiggle" data-age="lg" data-tag="fun">
                <div class="circle" style="background:#fff9c4">
                    <div class="badge">Older kids</div>
                    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="22" y="22" width="16" height="16" rx="3" fill="#ef9a9a"
                            stroke="#e53935" stroke-width="1.5" />
                        <path d="M38 28 Q42 26 42 30 Q42 34 38 32" fill="#ef9a9a" stroke="#e53935" stroke-width="1.5" />
                        <rect x="22" y="40" width="16" height="16" rx="3" fill="#a5d6a7"
                            stroke="#388e3c" stroke-width="1.5" />
                        <path d="M30 40 Q28 36 32 36 Q36 36 34 40" fill="#a5d6a7" stroke="#388e3c" stroke-width="1.5" />
                        <rect x="40" y="40" width="16" height="16" rx="3" fill="#80deea"
                            stroke="#00897b" stroke-width="1.5" />
                        <path d="M40 48 Q36 46 36 50 Q36 54 40 52" fill="#80deea" stroke="#00897b" stroke-width="1.5" />
                        <rect x="40" y="22" width="16" height="16" rx="3" fill="#ce93d8"
                            stroke="#8e24aa" stroke-width="1.5" />
                    </svg>
                </div>
                <div class="label">Do a Puzzle</div>
            </div>

            <!-- Build Something -->
            <div class="circle-wrap anim-wiggle" data-age="sm" data-tag="fun">
                <div class="circle" style="background:#ffe0b2">
                    <div class="badge">Little ones</div>
                    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="28" y="52" width="24" height="12" rx="2" fill="#ef9a9a"
                            stroke="#e53935" stroke-width="1.5" />
                        <rect x="32" y="40" width="16" height="13" rx="2" fill="#ffcc80"
                            stroke="#f57c00" stroke-width="1.5" />
                        <rect x="35" y="30" width="10" height="11" rx="2" fill="#80cbc4"
                            stroke="#00897b" stroke-width="1.5" />
                        <rect x="38" y="22" width="6" height="9" rx="2" fill="#ce93d8"
                            stroke="#8e24aa" stroke-width="1.5" />
                        <rect x="20" y="48" width="8" height="16" rx="2" fill="#a5d6a7"
                            stroke="#388e3c" stroke-width="1.5" />
                        <rect x="52" y="48" width="8" height="16" rx="2" fill="#42a5f5"
                            stroke="#1565c0" stroke-width="1.5" />
                    </svg>
                </div>
                <div class="label">Build Something</div>
            </div>

            <!-- Draw Your Mood -->
            <div class="circle-wrap anim-float" data-age="all" data-tag="fun">
                <div class="circle" style="background:#f8bbd0">
                    <div class="badge">Fun</div>
                    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="20" y="22" width="40" height="34" rx="4" fill="#fff9c4"
                            stroke="#f9a825" stroke-width="2" />
                        <circle cx="32" cy="35" r="5" fill="#ef9a9a" />
                        <circle cx="48" cy="35" r="5" fill="#80cbc4" />
                        <path d="M22 44 Q40 54 58 44" stroke="#ce93d8" stroke-width="2.5" stroke-linecap="round"
                            fill="none" />
                        <rect x="36" y="56" width="8" height="14" rx="2" fill="#ffcc80"
                            stroke="#f57c00" stroke-width="1.5" />
                        <circle cx="40" cy="57" r="3" fill="#f57c00" />
                    </svg>
                </div>
                <div class="label">Draw Your Mood</div>
            </div>

            <!-- Ask for a Hug — coming -->
            <div class="circle-wrap coming" data-age="all" data-tag="calm">
                <div class="circle" style="background:#dcedc8">
                    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <ellipse cx="40" cy="34" rx="11" ry="12" fill="#a5d6a7"
                            stroke="#388e3c" stroke-width="2" />
                        <circle cx="36" cy="31" r="2" fill="#2e7d32" />
                        <circle cx="44" cy="31" r="2" fill="#2e7d32" />
                        <path d="M36 37 Q40 41 44 37" stroke="#2e7d32" stroke-width="1.5" stroke-linecap="round"
                            fill="none" />
                        <path d="M22 62 Q22 48 40 48 Q58 48 58 62" fill="#c8e6c9" stroke="#388e3c" stroke-width="2" />
                        <path d="M22 56 Q16 52 18 46 Q22 44 26 50" fill="#a5d6a7" stroke="#388e3c" stroke-width="1.5" />
                        <path d="M58 56 Q64 52 62 46 Q58 44 54 50" fill="#a5d6a7" stroke="#388e3c" stroke-width="1.5" />
                    </svg>
                </div>
                <div class="label">Ask for a Hug</div>
            </div>

        </div>
    </div>

    <script>
        function fil(el, type) {
            document.querySelectorAll('.chip').forEach(c => c.classList.remove('on'));
            el.classList.add('on');
            document.querySelectorAll('.circle-wrap:not(.coming)').forEach(card => {
                const age = card.dataset.age,
                    tag = card.dataset.tag;
                const show = type === 'all' || age === type || age === 'all' || tag === type;
                card.style.display = show ? '' : 'none';
            });
        }
    </script>
@endsection
