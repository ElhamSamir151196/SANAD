@extends('layouts.student')

@section('content')

    <style>
        
        .cloud {
            background: #81d4fa;
            border-radius: 50px;
            padding: 15px 30px;
            display: inline-block;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .title-box {
            background: #ffeb3b;
            color: #333;
            padding: 12px 40px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 2.2rem;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .strategy-circle {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            transition: all 0.3s;
            margin: 15px auto;
            background: white;
        }

        .strategy-circle:hover {
            transform: scale(1.08);
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
        }

        .icon {
            font-size: 4.5rem;
            margin-bottom: 8px;
        }

        .label {
            font-weight: bold;
            color: #333;
            font-size: 1.1rem;
        }
    </style>


   

 <div class="container py-5">

        <!-- Header -->
        <div class="text-center mb-5">
            <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
                <div class="cloud">
                    <h2 class="mb-0 fw-bold text-white">what can I do?</h2>
                </div>

                <div>
                    <div class="title-box">calming</div>
                    <div class="title-box mt-2">strategies</div>
                </div>
            </div>

            <div class="mt-4">
                <span class="badge bg-success fs-4 px-4 py-2 rounded-pill">I can...</span>
            </div>
        </div>

        <!-- Grid -->
        <div class="row g-4 justify-content-center">

            <!-- 1 -->
            <div class="col-lg-4 col-md-6 col-6">
                <div class="strategy-circle bg-pink" style="background: linear-gradient(145deg, #fce4ec, #f8bbd0);">
                    <div class="icon">🥤🍎</div>
                    <div class="label">water and snacks</div>
                </div>
            </div>

            <!-- 2 -->
            <div class="col-lg-4 col-md-6 col-6">
                <div class="strategy-circle" style="background: linear-gradient(145deg, #b2dfdb, #80cbc4);">
                    <div class="icon">🤗</div>
                    <div class="label">ask for a hug</div>
                </div>
            </div>

            <!-- 3 -->
            <div class="col-lg-4 col-md-6 col-6">
                <div class="strategy-circle" style="background: linear-gradient(145deg, #ffe0b2, #ffcc80);">
                    <div class="icon">📖</div>
                    <div class="label">read a book</div>
                </div>
            </div>

            <!-- 4 -->
            <div class="col-lg-4 col-md-6 col-6">
                <div class="strategy-circle" style="background: linear-gradient(145deg, #c8e6c9, #a5d6a7);">
                    <div class="icon">🫧</div>
                    <div class="label">use fidget toy</div>
                </div>
            </div>

            <!-- 5 -->
            <div class="col-lg-4 col-md-6 col-6">
                <div class="strategy-circle" style="background: linear-gradient(145deg, #e8f5e9, #c8e6c9);">
                    <div class="icon">🧸</div>
                    <div class="label">hug a teddy</div>
                </div>
            </div>

            <!-- 6 -->
            <div class="col-lg-4 col-md-6 col-6">
                <div class="strategy-circle" style="background: linear-gradient(145deg, #bbdefb, #90caf9);">
                    <div class="icon">🌈</div>
                    <div class="label">blow pinwheel</div>
                </div>
            </div>

            <!-- 7 -->
            <div class="col-lg-4 col-md-6 col-6">
                <div class="strategy-circle" style="background: linear-gradient(145deg, #fff9c4, #fff176);">
                    <div class="icon">🧱</div>
                    <div class="label">build something</div>
                </div>
            </div>

            <!-- 8 -->
            <div class="col-lg-4 col-md-6 col-6">
                <div class="strategy-circle" style="background: linear-gradient(145deg, #f3e5f5, #e1bee7);">
                    <div class="icon">🌈</div>
                    <div class="label">rainbow breaths</div>
                </div>
            </div>

            <!-- 9 -->
            <div class="col-lg-4 col-md-6 col-6">
                <div class="strategy-circle" style="background: linear-gradient(145deg, #f8bbd0, #f48fb1);">
                    <div class="icon">🧩</div>
                    <div class="label">do a puzzle</div>
                </div>
            </div>

        </div>

       
    </div>

  
@endsection
