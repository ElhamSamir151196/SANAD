{{-- resources/views/contact.blade.php --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Contact With Sanad Team</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" />

    <style>
        * {
            margin: 0;
            padding: 0;
        }

        body {
            background-image: url('{{ asset('images/contact.png') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
        }

        .overlay {
            background: linear-gradient(135deg, rgba(30, 64, 175, 0.35), rgba(16, 185, 129, 0.35));
            min-height: 100vh;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 12px 16px;
        }

        .btn-send {
            background: linear-gradient(90deg, #1e40af, #10b981);
            border: none;
            padding: 14px 40px;
            font-weight: bold;
            border-radius: 50px;
        }
    </style>
</head>

<body>


    <div class="overlay d-flex align-items-center">
        <div class="container">
            <div class="p-4">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10 ">

                    <div class="card shadow-lg p-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-primary">تواصل مع فريق سند</h2>
                            <p class="text-muted">نحن هنا لمساعدتك. أرسل رسالتك وسنجاوبك في أقرب وقت.</p>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success text-center">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('contact.send') }}" method="POST">
                            @csrf

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">الاسم الكامل</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-medium">البريد الإلكتروني</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-medium">الموضوع</label>
                                    <input type="text" name="subject" class="form-control" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-medium">الرسالة</label>
                                    <textarea name="message" rows="6" class="form-control" required></textarea>
                                </div>

                                <div class="col-12 text-center pt-3">
                                    <button type="submit" class="btn btn-success btn-lg btn-send text-white">
                                        إرسال الرسالة
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="text-center mt-4 text-white">
                        <small>سنرد عليك في أسرع وقت ممكن</small>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
