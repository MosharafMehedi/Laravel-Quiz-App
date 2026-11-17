<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — Learn. Quiz. Win.</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * { font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
        body {
            background: #f8fafc;
            color: #1e293b;
            overflow-x: hidden;
        }

        /* ===== NAVBAR ===== */
        .landing-navbar {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .landing-navbar .brand {
            font-size: 1.4rem;
            font-weight: 700;
            color: #4f46e5;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .landing-navbar .brand i { font-size: 1.6rem; }
        .landing-navbar .nav-link {
            color: #475569;
            font-weight: 500;
            font-size: 0.95rem;
        }
        .landing-navbar .nav-link:hover { color: #4f46e5; }

        .btn-gradient {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff;
            border: none;
            padding: 0.55rem 1.4rem;
            border-radius: 0.6rem;
            font-weight: 600;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .btn-gradient:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 10px 25px rgba(79,70,229,0.35);
        }
        .btn-outline-custom {
            border: 1.5px solid #cbd5e1;
            color: #1e293b;
            padding: 0.55rem 1.4rem;
            border-radius: 0.6rem;
            font-weight: 600;
            background: transparent;
            transition: all 0.15s;
        }
        .btn-outline-custom:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #1e293b;
        }

        /* ===== HERO ===== */
        .hero {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #a855f7 100%);
            color: #fff;
            padding: 6rem 0 7rem;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            top: -200px; right: -150px;
        }
        .hero::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: rgba(255,255,255,0.06);
            border-radius: 50%;
            bottom: -150px; left: -100px;
        }
        .hero .container { position: relative; z-index: 2; }
        .hero h1 {
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 1.2rem;
        }
        .hero p.lead {
            font-size: 1.15rem;
            opacity: 0.92;
            margin-bottom: 2rem;
            max-width: 540px;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: rgba(255,255,255,0.15);
            padding: 0.4rem 0.9rem;
            border-radius: 999px;
            font-size: 0.85rem;
            margin-bottom: 1.2rem;
            border: 1px solid rgba(255,255,255,0.25);
        }
        .hero .btn-gradient {
            background: #fff;
            color: #4f46e5;
        }
        .hero .btn-gradient:hover {
            color: #4f46e5;
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        }
        .hero .btn-outline-custom {
            border-color: rgba(255,255,255,0.5);
            color: #fff;
        }
        .hero .btn-outline-custom:hover {
            background: rgba(255,255,255,0.12);
            color: #fff;
            border-color: #fff;
        }

        /* Hero illustration card */
        .hero-visual {
            position: relative;
        }
        .quiz-card {
            background: #fff;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 25px 60px rgba(0,0,0,0.3);
            color: #1e293b;
        }
        .quiz-card .q-num {
            font-size: 0.8rem;
            color: #64748b;
            margin-bottom: 0.5rem;
        }
        .quiz-card .q-text {
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1.05rem;
        }
        .quiz-option {
            border: 1.5px solid #e2e8f0;
            border-radius: 0.6rem;
            padding: 0.65rem 0.9rem;
            margin-bottom: 0.6rem;
            font-size: 0.92rem;
            cursor: pointer;
            transition: all 0.15s;
        }
        .quiz-option:hover {
            border-color: #4f46e5;
            background: #f5f3ff;
        }
        .quiz-option.correct {
            border-color: #22c55e;
            background: #f0fdf4;
            color: #15803d;
            font-weight: 600;
        }

        /* ===== STATS ===== */
        .stats-section {
            margin-top: -4rem;
            position: relative;
            z-index: 5;
        }
        .stat-card {
            background: #fff;
            border-radius: 1rem;
            padding: 1.75rem 1.5rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            border: 1px solid #f1f5f9;
            transition: transform 0.2s;
            height: 100%;
        }
        .stat-card:hover { transform: translateY(-4px); }
        .stat-card i {
            font-size: 2rem;
            color: #4f46e5;
            margin-bottom: 0.6rem;
        }
        .stat-card h3 {
            font-size: 1.9rem;
            font-weight: 800;
            margin: 0;
            color: #1e293b;
        }
        .stat-card p {
            color: #64748b;
            margin: 0;
            font-size: 0.9rem;
        }

        /* ===== FEATURES ===== */
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        .section-title .subtitle {
            color: #4f46e5;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .section-title h2 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-top: 0.5rem;
        }
        .section-title p {
            color: #64748b;
            max-width: 600px;
            margin: 0.6rem auto 0;
        }
        .feature-card {
            background: #fff;
            border-radius: 1rem;
            padding: 2rem 1.5rem;
            height: 100%;
            border: 1px solid #f1f5f9;
            transition: all 0.25s;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(79,70,229,0.1);
            border-color: #e0e7ff;
        }
        .feature-icon {
            width: 56px; height: 56px;
            border-radius: 0.9rem;
            background: linear-gradient(135deg, #eef2ff, #f5f3ff);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }
        .feature-icon i {
            font-size: 1.6rem;
            color: #4f46e5;
        }
        .feature-card h5 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .feature-card p {
            color: #64748b;
            font-size: 0.92rem;
            margin: 0;
        }

        /* ===== HOW IT WORKS ===== */
        .how-section { background: #fff; }
        .step-card {
            text-align: center;
            padding: 1rem;
            position: relative;
        }
        .step-num {
            width: 60px; height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff;
            font-size: 1.4rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 10px 25px rgba(79,70,229,0.3);
        }
        .step-card h5 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .step-card p {
            color: #64748b;
            font-size: 0.9rem;
        }

        /* ===== CTA ===== */
        .cta-section {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff;
            padding: 4rem 0;
            border-radius: 1.5rem;
            margin: 3rem auto;
        }
        .cta-section h2 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.75rem;
        }
        .cta-section p {
            opacity: 0.9;
            margin-bottom: 1.5rem;
        }
        .cta-section .btn-gradient {
            background: #fff;
            color: #4f46e5;
        }
        .cta-section .btn-gradient:hover {
            color: #4f46e5;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        /* ===== FOOTER ===== */
        .landing-footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 2.5rem 0 1.5rem;
            margin-top: 4rem;
        }
        .landing-footer .brand {
            color: #fff;
            font-weight: 700;
            font-size: 1.2rem;
            text-decoration: none;
        }
        .landing-footer a { color: #94a3b8; text-decoration: none; font-size: 0.9rem; }
        .landing-footer a:hover { color: #fff; }
        .landing-footer .footer-bottom {
            border-top: 1px solid #1e293b;
            padding-top: 1rem;
            margin-top: 1.5rem;
            font-size: 0.85rem;
            text-align: center;
        }

        @media (max-width: 991px) {
            .hero { padding: 4rem 0 6rem; text-align: center; }
            .hero h1 { font-size: 2.2rem; }
            .hero p.lead { margin-left: auto; margin-right: auto; }
            .hero-visual { margin-top: 3rem; }
        }
    </style>
</head>
<body>

    {{-- ===== NAVBAR ===== --}}
    <nav class="landing-navbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ url('/') }}" class="brand">
                <i class="bi bi-mortarboard-fill"></i> {{ config('app.name') }}
            </a>
            <div class="d-flex align-items-center gap-2 gap-md-3">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-gradient btn-sm px-3">Dashboard</a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="btn btn-gradient btn-sm px-3">Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-custom btn-sm px-3 d-none d-sm-inline-block">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-gradient btn-sm px-3">Get Started</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- ===== HERO ===== --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-badge">
                        <i class="bi bi-stars"></i> Level-based Learning Platform
                    </div>
                    <h1>শিখুন, কুইজ দিন, নিজেকে যাচাই করুন</h1>
                    <p class="lead">
                        গণিত, পদার্থবিজ্ঞান, বাংলা সহ বিভিন্ন বিষয়ে level-by-level কুইজ দিয়ে
                        নিজের জ্ঞান যাচাই করুন এবং এগিয়ে যান।
                    </p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-gradient btn-lg px-4">
                                <i class="bi bi-rocket-takeoff me-1"></i> শুরু করুন
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-custom btn-lg px-4">
                                <i class="bi bi-box-arrow-in-right me-1"></i> লগইন
                            </a>
                        @else
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                               class="btn btn-gradient btn-lg px-4">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard এ যান
                            </a>
                        @endguest
                    </div>
                </div>

                <div class="col-lg-6 hero-visual">
                    <div class="quiz-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary-subtle text-primary-emphasis">Level 1</span>
                            <span class="badge bg-success-subtle text-success-emphasis">
                                <i class="bi bi-clock"></i> 09:42
                            </span>
                        </div>
                        <div class="q-num">প্রশ্ন ৩ / ১০</div>
                        <div class="q-text">৫ + ৭ = কত?</div>
                        <div class="quiz-option">ক) ১০</div>
                        <div class="quiz-option correct">
                            খ) ১২ <i class="bi bi-check-circle-fill float-end"></i>
                        </div>
                        <div class="quiz-option">গ) ১৪</div>
                        <div class="quiz-option">ঘ) ১৫</div>
                        <div class="progress mt-3" style="height: 6px;">
                            <div class="progress-bar bg-primary" style="width: 30%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== STATS ===== --}}
    <section class="stats-section">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <i class="bi bi-grid-3x3-gap"></i>
                        <h3>{{ \App\Models\Category::where('status',1)->count() ?? 0 }}+</h3>
                        <p>বিষয়</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <i class="bi bi-layers"></i>
                        <h3>{{ \App\Models\Level::where('status',1)->count() ?? 0 }}+</h3>
                        <p>লেভেল</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <i class="bi bi-question-circle"></i>
                        <h3>{{ \App\Models\Question::where('status',1)->count() ?? 0 }}+</h3>
                        <p>প্রশ্ন</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <i class="bi bi-people"></i>
                        <h3>{{ \App\Models\User::count() ?? 0 }}+</h3>
                        <p>শিক্ষার্থী</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== FEATURES ===== --}}
    <section class="py-5 mt-4">
        <div class="container">
            <div class="section-title">
                <div class="subtitle">Features</div>
                <h2>কেন আমাদের কুইজ প্ল্যাটফর্ম?</h2>
                <p>সহজ, মজার এবং কার্যকর উপায়ে নিজের জ্ঞান যাচাই করুন</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-layers"></i></div>
                        <h5>লেভেল-ভিত্তিক কুইজ</h5>
                        <p>প্রতিটি বিষয়ে ধাপে ধাপে কঠিন হবে। আগের লেভেল পাস করলেই পরের লেভেল আনলক হবে।</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-translate"></i></div>
                        <h5>বাংলা ও ইংরেজি</h5>
                        <p>প্রতিটি প্রশ্ন ও অপশন বাংলা এবং ইংরেজি — দুই ভাষায় পাওয়া যাবে।</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-stopwatch"></i></div>
                        <h5>টাইমার কুইজ</h5>
                        <p>প্রতিটি কুইজে নির্দিষ্ট সময়। সময় শেষ হলে অটো সাবমিট — বাস্তব পরীক্ষার মতো।</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-graph-up-arrow"></i></div>
                        <h5>প্রোগ্রেস ট্র্যাকিং</h5>
                        <p>কোন লেভেল আনলক হয়েছে, কোথায় কত স্কোর — সব এক জায়গায় দেখুন।</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-trophy"></i></div>
                        <h5>বেস্ট স্কোর</h5>
                        <p>প্রতিটি লেভেলে আপনার সর্বোচ্চ স্কোর সংরক্ষিত থাকবে — নিজেকে ছাড়িয়ে যান।</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-phone"></i></div>
                        <h5>মোবাইল-বান্ধব</h5>
                        <p>যেকোনো ডিভাইসে — মোবাইল, ট্যাবলেট বা ডেস্কটপে সুন্দরভাবে কাজ করবে।</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== HOW IT WORKS ===== --}}
    <section class="how-section py-5">
        <div class="container">
            <div class="section-title">
                <div class="subtitle">How It Works</div>
                <h2>মাত্র ৩ ধাপে শুরু করুন</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-num">1</div>
                        <h5>রেজিস্টার করুন</h5>
                        <p>নাম, ইমেইল আর পাসওয়ার্ড দিয়ে ফ্রি অ্যাকাউন্ট খুলুন।</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-num">2</div>
                        <h5>বিষয় বেছে নিন</h5>
                        <p>গণিত, পদার্থবিজ্ঞান বা বাংলা — যেকোনো বিষয়ের Level 1 থেকে শুরু করুন।</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-num">3</div>
                        <h5>কুইজ দিন ও এগিয়ে যান</h5>
                        <p>কুইজ পাস করে পরের লেভেল আনলক করুন এবং নিজের সেরাটা দিন।</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CTA ===== --}}
    <div class="container">
        <div class="cta-section text-center">
            <h2>আজই শুরু করুন আপনার যাত্রা</h2>
            <p>বিনামূল্যে অ্যাকাউন্ট খুলে প্রথম কুইজটি দিন এখনই।</p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-gradient btn-lg px-4">
                    <i class="bi bi-rocket-takeoff me-1"></i> ফ্রি রেজিস্ট্রেশন
                </a>
            @else
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                   class="btn btn-gradient btn-lg px-4">
                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                </a>
            @endguest
        </div>
    </div>

    {{-- ===== FOOTER ===== --}}
    <footer class="landing-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <a href="{{ url('/') }}" class="brand">
                        <i class="bi bi-mortarboard-fill"></i> {{ config('app.name') }}
                    </a>
                    <p class="mt-3 mb-0" style="max-width: 400px;">
                        লেভেল-ভিত্তিক কুইজ প্ল্যাটফর্ম। বাংলা ও ইংরেজিতে শিখুন, যাচাই করুন, এগিয়ে যান।
                    </p>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white fw-bold mb-3">Links</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Register</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white fw-bold mb-3">Contact</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="mailto:info@quizapp.com"><i class="bi bi-envelope me-1"></i> info@quizapp.com</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>