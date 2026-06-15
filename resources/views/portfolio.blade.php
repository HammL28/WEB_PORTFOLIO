<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name ?? 'Muhammad Ilham' }} - Portfolio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg: #f3f4f6;
            --card: rgba(255, 255, 255, 0.7);
            --text: #0f172a;
            --muted: #475569;
            --primary: #3b82f6;
            --primary-grad: linear-gradient(135deg, #3b82f6, #8b5cf6);
            --shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.04);
            --border: rgba(255, 255, 255, 0.5);
            --nav-link: #475569;
            --input-bg: #ffffff;
        }

        body.dark-mode {
            --bg: #0b0f19;
            --card: rgba(30, 41, 59, 0.5);
            --text: #f8fafc;
            --muted: #94a3b8;
            --primary: #60a5fa;
            --primary-grad: linear-gradient(135deg, #60a5fa, #a78bfa);
            --shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
            --border: rgba(255, 255, 255, 0.08);
            --nav-link: #e2e8f0;
            --input-bg: #1e293b;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            scroll-behavior: smooth;
            transition: background 0.4s ease, color 0.4s ease;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand {
            color: var(--text) !important;
            transition: color 0.4s ease;
        }

        p, .text-muted, .project-card p {
            color: var(--muted) !important;
            transition: color 0.4s ease;
        }

        body::before, body::after {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            filter: blur(120px);
            z-index: -1;
            opacity: 0.5;
            pointer-events: none;
        }
        body::before { top: -100px; right: -100px; background: rgba(59, 130, 246, 0.3); }
        body::after { top: 600px; left: -150px; background: rgba(139, 92, 246, 0.2); }

        .navbar {
            background: rgba(255, 255, 255, 0.6) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            transition: background 0.3s, border-color 0.3s;
        }
        body.dark-mode .navbar {
            background: rgba(11, 15, 25, 0.6) !important;
        }
        .nav-link {
            color: var(--nav-link) !important;
            transition: color 0.3s ease;
        }
        .nav-link:hover {
            color: var(--primary) !important;
        }

        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 100px;
        }

        .hero-title {
            font-size: 3.8rem;
            font-weight: 800;
            letter-spacing: -1px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6, #ec4899);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientShift 5s ease infinite;
        }

        .hero-tagline {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--primary) !important;
            letter-spacing: -0.5px;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card {
            background: var(--card);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow: var(--shadow);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), border-color 0.3s, background 0.4s;
        }

        .profile-img-container {
            position: relative;
            display: inline-block;
        }
        .profile-img-container::before {
            content: "";
            position: absolute;
            inset: -8px;
            background: var(--primary-grad);
            border-radius: 40px;
            z-index: -1;
            opacity: 0.7;
            filter: blur(8px);
        }

        .profile-img {
            width: 320px;
            height: 320px;
            object-fit: cover;
            border-radius: 32px;
            border: 4px solid rgba(255, 255, 255, 0.8);
        }

        .section-title {
            text-align: center;
            font-weight: 800;
            font-size: 2.2rem;
            margin-bottom: 50px;
            letter-spacing: -0.5px;
        }
        .section-title::after {
            content: "";
            width: 40px;
            height: 5px;
            background: var(--primary-grad);
            display: block;
            margin: 12px auto 0;
            border-radius: 10px;
        }

        .progress { background-color: rgba(0,0,0,0.05); height: 6px; border-radius: 10px; overflow: visible;}
        body.dark-mode .progress { background-color: rgba(255,255,255,0.05); }
        .progress-bar {
            background: var(--primary-grad);
            border-radius: 10px;
            position: relative;
        }

        .skill-card {
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--card);
        }
        .skill-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(59, 130, 246, 0.15);
            border-color: var(--primary);
        }
        .skill-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(59, 130, 246, 0.1);
            color: var(--primary);
            font-size: 1.3rem;
        }

        .timeline {
            position: relative;
            padding-left: 30px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 5px;
            bottom: 5px;
            width: 2px;
            background: linear-gradient(to bottom, var(--primary), rgba(139, 92, 246, 0.1));
        }
        .timeline-item {
            position: relative;
            padding-bottom: 35px;
        }
        .timeline-item:last-child {
            padding-bottom: 0;
        }
        .timeline-dot {
            position: absolute;
            left: -30px;
            top: 5px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--bg);
            border: 4px solid var(--primary);
            z-index: 2;
            transition: all 0.3s ease;
        }
        .timeline-item:hover .timeline-dot {
            background: var(--primary);
            box-shadow: 0 0 0 6px rgba(59, 130, 246, 0.25);
        }
        .timeline-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            box-shadow: var(--shadow);
            transition: border-color 0.3s ease;
        }
        .timeline-card:hover {
            border-color: rgba(59, 130, 246, 0.3);
        }

        .project-card { overflow: hidden; }
        .project-card:hover {
            transform: translateY(-8px);
            border-color: rgba(59, 130, 246, 0.3);
        }
        .project-img-wrapper {
            position: relative;
            height: 220px;
            overflow: hidden;
        }
        .project-card img { transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1); }
        .project-card:hover img { transform: scale(1.06); }

        .badge-tech {
            background: rgba(59, 130, 246, 0.08);
            color: var(--primary);
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-right: 6px;
            display: inline-block;
            margin-bottom: 6px;
            border: 1px solid rgba(59, 130, 246, 0.1);
        }

        .social-link {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--card);
            border: 1px solid var(--border);
            color: var(--text);
            transition: all 0.3s;
            text-decoration: none;
        }
        .social-link:hover {
            background: var(--primary-grad);
            color: white !important;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2);
        }

        .btn-gradient {
            background: var(--primary-grad);
            color: white !important;
            border: none;
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.15);
            transition: all 0.3s;
        }
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(59, 130, 246, 0.25);
        }

        .theme-toggle-btn {
            border-radius: 50px;
            padding: 6px 16px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            background: transparent;
            color: var(--text) !important;
            border: 1px solid var(--text) !important;
        }
        .theme-toggle-btn:hover {
            background: var(--text);
            color: var(--bg) !important;
        }

        .form-control {
            background-color: var(--input-bg);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 12px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            background-color: var(--input-bg);
            color: var(--text);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        }
        body.dark-mode .form-control {
            color: #f8fafc;
        }
        body.dark-mode .form-control::placeholder {
            color: #64748b;
        }
        .contact-icon-box {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#home" style="letter-spacing:-0.5px;">{{ $user->name ?? 'Muhammad Ilham' }}</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item"><a class="nav-link fw-medium" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="#profil">Profil</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="#experience">Experience</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="#contact">Contact</a></li>
                    <li class="nav-item ms-lg-2">
                        <button id="themeToggle" onclick="toggleTheme()" class="btn btn-sm theme-toggle-btn">
                            <i id="themeIcon" class="fas fa-moon"></i>
                            <span id="themeText">Dark Mode</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-md-7 text-center text-md-start" data-aos="fade-right">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3 fw-semibold border border-primary-subtle">Available for Hire</span>
                    
                    <h1 class="hero-title mb-1">
                        @if($user->profile && $user->profile->username)
                            {{ $user->profile->username }}
                        @else
                            Muhammad Ilham
                        @endif
                    </h1>
                    
                    <p class="hero-tagline mb-3">
                        {{ $user->profile->title ?? 'Fullstack Web Developer & UI Designer' }}
                    </p>
                    
                    <p class="fs-5 mb-4 lh-base">
                        {{ $user->profile->short_bio ?? 'Mengubah baris kode menjadi aplikasi web yang scalable, berarsitektur bersih, dan dibalut dengan antarmuka modern yang memanjakan mata pengguna.' }}
                    </p>
                    <div class="d-flex justify-content-center justify-content-md-start gap-3 mb-4">
                        <a href="https://github.com" target="_blank" class="social-link"><i class="fab fa-github fa-lg"></i></a>
                        <a href="https://linkedin.com" target="_blank" class="social-link"><i class="fab fa-linkedin fa-lg"></i></a>
                        <a href="https://instagram.com" target="_blank" class="social-link"><i class="fab fa-instagram fa-lg"></i></a>
                    </div>
                    <a href="#contact" class="btn btn-gradient rounded-pill px-5 py-3 fw-semibold">Get In Touch</a>
                </div>
                
                <div class="col-md-5 text-center" data-aos="fade-left">
                    <div class="profile-img-container">
                        <img class="profile-img" src="{{ ($user->profile && $user->profile->photo_profile) ? asset('storage/' . $user->profile->photo_profile) : asset('images/animekece.jpg') }}" alt="Foto Profil">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="profil" class="py-5">
        <div class="container">
            <h2 class="section-title">Profil</h2>
            <div class="card p-4 shadow-sm" data-aos="fade-up">
                <div class="row g-4 text-center text-sm-start">
                    <div class="col-sm-6 col-md-3">
                        <p class="mb-1 small fw-medium text-uppercase text-muted">Nama Lengkap</p>
                        <h6 class="fw-bold mb-0">{{ $user->name ?? 'Muhammad Ilham' }}</h6>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <p class="mb-1 small fw-medium text-uppercase text-muted">Lokasi</p>
                        <h6 class="fw-bold mb-0">{{ $user->profile->location ?? 'Tasikmalaya, Indonesia' }}</h6>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <p class="mb-1 small fw-medium text-uppercase text-muted">Spesialisasi</p>
                        <h6 class="fw-bold mb-0">{{ $user->profile->title ?? 'Web Developer' }}</h6>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <p class="mb-1 small fw-medium text-uppercase text-muted">Status Portofolio</p>
                        <h6 class="fw-bold mb-0 text-success"><i class="fas fa-circle fa-xs me-2"></i>Active / Open</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="skills" class="py-5">
        <div class="container">
            <h2 class="section-title">Skills</h2>
            <div class="row g-4">
                @forelse($user->skills ?? [] as $skill)
                    <div class="col-md-4 col-lg-3" data-aos="zoom-in">
                        <div class="card p-4 skill-card">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="skill-icon">
                                    <i class="fas fa-code"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $skill->name ?? $skill->skill_name }}</h6>
                                    <small class="text-muted">
                                        @if(($skill->level ?? $skill->proficiency_level) >= 85) Expert 
                                        @elseif(($skill->level ?? $skill->proficiency_level) >= 70) Advanced 
                                        @else Intermediate @endif
                                    </small>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1 small fw-medium">
                                <span class="text-muted">Proficiency</span>
                                <span class="text-primary fw-bold">{{ $skill->level ?? $skill->proficiency_level }}%</span>
                            </div>
                            <div class="progress"><div class="progress-bar" style="width: {{ $skill->level ?? $skill->proficiency_level }}%"></div></div>
                        </div>
                    </div>
                @empty
                    @foreach([
                        ['Laravel', 90, 'fab fa-laravel', 'Expert'], 
                        ['Bootstrap', 85, 'fab fa-bootstrap', 'Expert'], 
                        ['MySQL', 80, 'fas fa-database', 'Advanced'], 
                        ['RESTful API', 85, 'fas fa-network-wired', 'Advanced']
                    ] as $dummy)
                        <div class="col-md-4 col-lg-3" data-aos="zoom-in">
                            <div class="card p-4 skill-card">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="skill-icon">
                                        <i class="{{ $dummy[2] }}"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ $dummy[0] }}</h6>
                                        <small class="text-muted">{{ $dummy[3] }}</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-1 small fw-medium">
                                    <span class="text-muted">Proficiency</span>
                                    <span class="text-primary fw-bold">{{ $dummy[1] }}%</span>
                                </div>
                                <div class="progress"><div class="progress-bar" style="width: {{ $dummy[1] }}%"></div></div>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    <section id="experience" class="py-5">
        <div class="container">
            <h2 class="section-title">Experience</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="timeline">
                        @forelse($user->experiences ?? [] as $exp)
                            <div class="timeline-item" data-aos="fade-up">
                                <div class="timeline-dot"></div>
                                <div class="timeline-card">
                                    <div class="d-flex justify-content-between flex-wrap align-items-start gap-2 mb-2">
                                        <div>
                                            <h5 class="text-primary fw-bold mb-1">{{ $exp->title ?? $exp->position_title }}</h5>
                                            <span class="fw-medium text-muted small"><i class="fas fa-building me-1"></i> {{ $exp->company ?? $exp->organization_name }}</span>
                                        </div>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 small fw-semibold">{{ $exp->duration ?? 'Present' }}</span>
                                    </div>
                                    @if(!empty($exp->description))
                                        <p class="mt-3 small mb-0 lh-base">{{ $exp->description }}</p>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="timeline-item" data-aos="fade-up">
                                <div class="timeline-dot"></div>
                                <div class="timeline-card">
                                    <div class="d-flex justify-content-between flex-wrap align-items-start gap-2 mb-2">
                                        <div>
                                            <h5 class="text-primary fw-bold mb-1">Fullstack Web Developer</h5>
                                            <span class="fw-medium text-muted small"><i class="fas fa-building me-1"></i> Tech Studio Indonesia (Tasikmalaya)</span>
                                        </div>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 small fw-semibold">2024 - Present</span>
                                    </div>
                                    <p class="mt-3 small mb-0 lh-base">Membangun aplikasi web berbasis Laravel dan mengoptimalkan performa database internal perusahaan, serta berkolaborasi dengan UI/UX designer dalam implementasi frontend.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="projects" class="py-5">
        <div class="container">
            <h2 class="section-title">Projects</h2>
            <div class="row g-4">
                @forelse($user->projects ?? [] as $project)
                    <div class="col-md-6" data-aos="fade-up">
                        <div class="card h-100 project-card">
                            <div class="project-img-wrapper">
                                @if($project->thumbnail && file_exists(public_path('storage/' . $project->thumbnail)))
                                    <img src="{{ asset('storage/' . $project->thumbnail) }}" class="card-img-top w-100 h-100" alt="{{ $project->project_title ?? $project->title }}" style="object-fit: cover;">
                                @else
                                    <img src="{{ asset('images/webportfolioilham.jpg') }}" class="card-img-top w-100 h-100" alt="Default Image" style="object-fit: cover;">
                                @endif
                            </div>
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="fw-bold mb-0">{{ $project->project_title ?? $project->title }}</h5>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3">{{ $project->project_type ?? ($project->category ?? 'Web') }}</span>
                                </div>
                                <p class="small">
                                    {{ $project->description }}
                                </p>
                                @if(!empty($project->technologies) || !empty($project->skills))
                                    <div class="mt-3">
                                        @php
                                            $techData = $project->technologies ?? $project->skills;
                                            $techArray = is_array($techData) ? $techData : explode(',', $techData);
                                        @endphp
                                        @foreach($techArray as $tech)
                                            <span class="badge-tech">{{ trim($tech) }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-6" data-aos="fade-up">
                        <div class="card h-100 project-card">
                            <div class="project-img-wrapper">
                                <img src="{{ asset('images/webportfolioilham.jpg') }}" class="card-img-top w-100 h-100" alt="webportfolioilham" style="object-fit: cover;">
                            </div>
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="fw-bold mb-0">Web Portofolio Pribadi</h5>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3">Web</span>
                                </div>
                                <p class="small">Website portofolio modern dengan fitur Dark Mode, animasi penyeberangan AOS, dan struktur responsif.</p>
                                <div class="mt-3">
                                    <span class="badge-tech">Laravel 11</span>
                                    <span class="badge-tech">Bootstrap 5</span>
                                    <span class="badge-tech">AOS Js</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="contact" class="py-5">
        <div class="container">
            <h2 class="section-title">Contact Me</h2>
            <div class="row g-5 justify-content-center" data-aos="fade-up">
                
                <div class="col-lg-5">
                    <div class="d-flex flex-column gap-4">
                        <div>
                            <h4 class="fw-bold mb-2">Mari Berkolaborasi!</h4>
                            <p class="text-muted">Punya proyek impian atau ingin mendiskusikan peluang kerja? Silakan hubungi saya melalui form atau info kontak di bawah ini.</p>
                        </div>
                        
                        @forelse($user->contacts ?? [] as $contact)
                            @php
                                $type = Str::lower($contact->type ?? $contact->contact_type);
                                $value = $contact->value ?? $contact->contact_value;
                            @endphp

                            @if($type == 'email')
                                <a href="mailto:{{ $value }}" class="text-decoration-none card p-3 d-flex flex-row align-items-center gap-3 shadow-none project-card">
                                    <div class="contact-icon-box" style="background: rgba(59, 130, 246, 0.1); color: var(--primary);">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div>
                                        <div class="text-uppercase small fw-bold text-muted" style="font-size:0.7rem;">Email</div>
                                        <div class="fw-bold" style="color: var(--text);">{{ $value }}</div>
                                    </div>
                                </a>
                            @elseif($type == 'whatsapp' || $type == 'telepon')
                                <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $value)) }}" target="_blank" class="text-decoration-none card p-3 d-flex flex-row align-items-center gap-3 shadow-none project-card">
                                    <div class="contact-icon-box" style="background: rgba(40, 167, 69, 0.1); color: #28a745;">
                                        <i class="fab fa-whatsapp"></i>
                                    </div>
                                    <div>
                                        <div class="text-uppercase small fw-bold text-muted" style="font-size:0.7rem;">WhatsApp</div>
                                        <div class="fw-bold" style="color: var(--text);">{{ $value }}</div>
                                    </div>
                                </a>
                            @elseif($type == 'instagram')
                                <a href="https://instagram.com/{{ ltrim($value, '@') }}" target="_blank" class="text-decoration-none card p-3 d-flex flex-row align-items-center gap-3 shadow-none project-card">
                                    <div class="contact-icon-box" style="background: rgba(236, 72, 153, 0.1); color: #ec4899;">
                                        <i class="fab fa-instagram"></i>
                                    </div>
                                    <div>
                                        <div class="text-uppercase small fw-bold text-muted" style="font-size:0.7rem;">Instagram</div>
                                        <div class="fw-bold" style="color: var(--text);">{{ $value }}</div>
                                    </div>
                                </a>
                            @else
                                <a href="{{ $value }}" target="_blank" class="text-decoration-none card p-3 d-flex flex-row align-items-center gap-3 shadow-none project-card">
                                    <div class="contact-icon-box" style="background: rgba(108, 117, 125, 0.1); color: #6c757d;">
                                        <i class="fas fa-link"></i>
                                    </div>
                                    <div>
                                        <div class="text-uppercase small fw-bold text-muted" style="font-size:0.7rem;">{{ $contact->type ?? $contact->contact_type }}</div>
                                        <div class="fw-bold" style="color: var(--text);">{{ $value }}</div>
                                    </div>
                                </a>
                            @endif
                        @empty
                            <a href="mailto:ilhamjuniorr18@gmail.com" class="text-decoration-none card p-3 d-flex flex-row align-items-center gap-3 shadow-none project-card">
                                <div class="contact-icon-box" style="background: rgba(59, 130, 246, 0.1); color: var(--primary);"><i class="fas fa-envelope"></i></div>
                                <div>
                                    <div class="text-uppercase small fw-bold text-muted" style="font-size:0.7rem;">Email</div>
                                    <div class="fw-bold" style="color: var(--text);">ilhamjuniorr18@gmail.com</div>
                                </div>
                            </a>
                        @endforelse
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card p-4 p-md-5">
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('contact.send') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" placeholder="Masukkan nama Anda" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Alamat Email</label>
                                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Pesan Anda</label>
                                <textarea name="message" class="form-control" rows="4" placeholder="Tulis pesan atau detail proyek Anda di sini..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-gradient rounded-pill w-100 py-3 fw-semibold">
                                <i class="fas fa-paper-plane me-2"></i> Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="text-center py-4 border-top mt-5 small text-muted">
        © 2026 {{ $user->name ?? 'Muhammad Ilham' }} - Tasikmalaya
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        function updateThemeUI(isDark) {
            const themeIcon = document.getElementById('themeIcon');
            const themeText = document.getElementById('themeText');
            
            if (isDark) {
                document.body.classList.add("dark-mode");
                themeIcon.className = "fas fa-sun";
                themeText.textContent = "Light Mode";
            } else {
                document.body.classList.remove("dark-mode");
                themeIcon.className = "fas fa-moon";
                themeText.textContent = "Dark Mode";
            }
        }

        function toggleTheme(){
            const willBeDark = !document.body.classList.contains("dark-mode");
            localStorage.setItem("theme", willBeDark ? "dark" : "light");
            updateThemeUI(willBeDark);
        }

        const savedTheme = localStorage.getItem("theme");
        if (savedTheme === "dark") {
            updateThemeUI(true);
        } else {
            updateThemeUI(false);
        }
    </script>
</body>
</html>