@extends('layouts.public')
@section('title', 'Home')
@section('meta_description', $websiteSettings['meta_description'] ?? ($settings->school_name ?? 'SHAFIESTA') . ' — Premier educational institution dedicated to academic excellence and character development.')

@section('content')
{{-- ═══════════════ HERO ═══════════════ --}}
<section class="pw-hero">
    <div class="container">
        <div class="pw-hero-grid">
            <div class="pw-hero-content">
                @if($heroSlides->count())
                    @php $slide = $heroSlides->first(); @endphp
                    <div class="pw-hero-eyebrow">{{ $slide->subtitle ?? 'Welcome to ' . ($settings->school_name ?? 'SHAFIESTA') }}</div>
                    <h1>{!! nl2br(e($slide->title)) !!}</h1>
                    @if($slide->description)
                        <p class="pw-hero-desc">{{ $slide->description }}</p>
                    @endif
                    <div class="pw-hero-actions">
                        @if($slide->button_text && $slide->button_url)
                            <a href="{{ $slide->button_url }}" class="pw-btn pw-btn-primary pw-btn-lg">
                                {{ $slide->button_text }} <i class="bi bi-arrow-right"></i>
                            </a>
                        @else
                            <a href="{{ route('public.about') }}" class="pw-btn pw-btn-primary pw-btn-lg">
                                Explore Our School <i class="bi bi-arrow-right"></i>
                            </a>
                        @endif
                        <a href="{{ route('public.admission') }}" class="pw-btn pw-btn-outline pw-btn-lg">
                            Admission Information
                        </a>
                    </div>
                @else
                    <div class="pw-hero-eyebrow">Welcome to {{ $settings->school_name ?? 'SHAFIESTA' }}</div>
                    <h1>Building Bright Minds,<br>Shaping a <em>Better Future</em></h1>
                    <p class="pw-hero-desc">
                        {{ $websiteSettings['hero_subtitle'] ?? 'Where knowledge, character and creativity come together to prepare students for a brighter tomorrow.' }}
                    </p>
                    <div class="pw-hero-actions">
                        <a href="{{ route('public.about') }}" class="pw-btn pw-btn-primary pw-btn-lg">
                            Explore Our School <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="{{ route('public.admission') }}" class="pw-btn pw-btn-outline pw-btn-lg">
                            Admission Information
                        </a>
                    </div>
                @endif
            </div>
            <div class="pw-hero-visual">
                @if($heroSlides->count() && $heroSlides->first()->image_path)
                    <img src="{{ asset('storage/'.$heroSlides->first()->image_path) }}" alt="{{ $settings->school_name ?? 'SHAFIESTA' }}" class="pw-hero-img-main">
                @elseif($settings && $settings->school_logo)
                    <img src="{{ asset('storage/'.$settings->school_logo) }}" alt="{{ $settings->school_name }}" class="pw-hero-img-main">
                @else
                    <div class="pw-hero-img-placeholder">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                @endif
                <div class="pw-hero-float f1">
                    <div class="pw-hero-float-icon green"><i class="bi bi-people-fill"></i></div>
                    <div class="pw-hero-float-text">
                        <div class="num" data-count="{{ $kpis['students'] ?? 0 }}">{{ $kpis['students'] ?? 0 }}+</div>
                        <div class="label">Students Enrolled</div>
                    </div>
                </div>
                <div class="pw-hero-float f2">
                    <div class="pw-hero-float-icon gold"><i class="bi bi-award-fill"></i></div>
                    <div class="pw-hero-float-text">
                        <div class="num">{{ $websiteSettings['established_year'] ?? '2010' }}</div>
                        <div class="label">Year Established</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════ TRUST STATISTICS ═══════════════ --}}
<section style="padding: 0 0 0;">
    <div class="container">
        <div class="pw-stats pw-animate">
            @if($statistics->count())
                @foreach($statistics as $stat)
                    <div class="pw-stat-item">
                        <div class="pw-stat-icon {{ $stat->color }}"><i class="bi bi-{{ $stat->icon ?? 'bar-chart' }}"></i></div>
                        <div class="pw-stat-num" data-count="{{ $stat->value }}">{{ number_format($stat->value) }}</div>
                        <div class="pw-stat-label">{{ $stat->label }}</div>
                    </div>
                @endforeach
            @else
                <div class="pw-stat-item">
                    <div class="pw-stat-icon green"><i class="bi bi-people-fill"></i></div>
                    <div class="pw-stat-num" data-count="{{ $kpis['students'] ?? 0 }}">{{ $kpis['students'] ?? 0 }}</div>
                    <div class="pw-stat-label">Students</div>
                </div>
                <div class="pw-stat-item">
                    <div class="pw-stat-icon gold"><i class="bi bi-person-video3"></i></div>
                    <div class="pw-stat-num" data-count="{{ $kpis['teachers'] ?? 0 }}">{{ $kpis['teachers'] ?? 0 }}</div>
                    <div class="pw-stat-label">Teachers</div>
                </div>
                <div class="pw-stat-item">
                    <div class="pw-stat-icon blue"><i class="bi bi-easel2-fill"></i></div>
                    <div class="pw-stat-num" data-count="{{ $kpis['classes'] ?? 0 }}">{{ $kpis['classes'] ?? 0 }}</div>
                    <div class="pw-stat-label">Classes</div>
                </div>
                <div class="pw-stat-item">
                    <div class="pw-stat-icon purple"><i class="bi bi-trophy-fill"></i></div>
                    <div class="pw-stat-num" data-count="15">15</div>
                    <div class="pw-stat-label">Years of Excellence</div>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- ═══════════════ ABOUT SCHOOL ═══════════════ --}}
<section class="pw-section">
    <div class="container">
        <div class="pw-about-grid">
            <div class="pw-about-visual pw-animate">
                <div class="pw-about-img-placeholder">
                    <i class="bi bi-building"></i>
                </div>
                <div class="pw-about-badge">
                    <div class="num">{{ $websiteSettings['established_year'] ?? '2010' }}</div>
                    <div class="label">Established</div>
                </div>
            </div>
            <div class="pw-about-content pw-animate pw-animate-delay-2">
                <div class="pw-label">About Our School</div>
                <h2>Where Education Meets Character</h2>
                <p>{{ $websiteSettings['welcome_message'] ?? ($settings->school_name ?? 'SHAFIESTA') . ' is committed to providing quality education that empowers students to become confident, creative, and responsible global citizens. Our dedicated faculty and modern facilities create an environment where every child can thrive.' }}</p>
                <div class="pw-check-list">
                    <div class="pw-check-item"><i class="bi bi-check-circle-fill"></i> Experienced & Caring Faculty</div>
                    <div class="pw-check-item"><i class="bi bi-check-circle-fill"></i> Student-Centered Learning Approach</div>
                    <div class="pw-check-item"><i class="bi bi-check-circle-fill"></i> Safe & Supportive Campus Environment</div>
                    <div class="pw-check-item"><i class="bi bi-check-circle-fill"></i> Modern Facilities & Technology</div>
                </div>
                <a href="{{ route('public.about') }}" class="pw-btn pw-btn-primary">
                    Discover Our Story <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════ WHY CHOOSE US ═══════════════ --}}
<section class="pw-section pw-section-alt">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">Why Choose Us</div>
            <h2>More Than Education</h2>
            <p>We help students learn, grow and prepare for the future.</p>
            <div class="pw-accent-line"></div>
        </div>
        <div class="row g-4">
            @if($whyChooseUs->count())
                @foreach($whyChooseUs as $i => $f)
                <div class="col-md-4">
                    <div class="pw-feature pw-animate pw-animate-delay-{{ ($i % 3) + 1 }}">
                        <div class="pw-feature-num">0{{ $i + 1 }}</div>
                        <div class="pw-feature-icon"><i class="bi bi-{{ $f->icon ?? 'check-circle' }}"></i></div>
                        <h4>{{ $f->title }}</h4>
                        <p>{{ $f->description }}</p>
                    </div>
                </div>
                @endforeach
            @else
                @php
                    $features = [
                        ['icon' => 'person-workspace', 'title' => 'Experienced Faculty', 'desc' => 'Qualified and dedicated teachers who inspire students to reach their full potential.'],
                        ['icon' => 'laptop', 'title' => 'Modern Learning', 'desc' => 'Technology-integrated classrooms and smart learning tools for 21st-century education.'],
                        ['icon' => 'trophy', 'title' => 'Academic Excellence', 'desc' => 'Consistent track record of outstanding results in board examinations.'],
                        ['icon' => 'music-note-beamed', 'title' => 'Co-Curricular Activities', 'desc' => 'Sports, cultural programs, debates and competitions for holistic development.'],
                        ['icon' => 'shield-check', 'title' => 'Safe Campus', 'desc' => 'Secure campus with CCTV monitoring and strict safety protocols.'],
                        ['icon' => 'heart-fill', 'title' => 'Character Development', 'desc' => 'Building integrity, respect and responsibility in every student.'],
                    ];
                @endphp
                @foreach($features as $i => $f)
                <div class="col-md-4">
                    <div class="pw-feature pw-animate pw-animate-delay-{{ ($i % 3) + 1 }}">
                        <div class="pw-feature-num">0{{ $i + 1 }}</div>
                        <div class="pw-feature-icon"><i class="bi bi-{{ $f['icon'] }}"></i></div>
                        <h4>{{ $f['title'] }}</h4>
                        <p>{{ $f['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

{{-- ═══════════════ PRINCIPAL MESSAGE ═══════════════ --}}
<section class="pw-section">
    <div class="container">
        <div class="pw-principal pw-animate">
            @if($websiteSettings['principal_photo'] ?? null)
                <img src="{{ asset('storage/'.$websiteSettings['principal_photo']) }}" alt="Principal" class="pw-principal-photo">
            @else
                <div class="pw-principal-photo-placeholder">
                    <i class="bi bi-person-badge"></i>
                </div>
            @endif
            <div>
                <div class="pw-label">Message from the Principal</div>
                <div class="pw-quote-icon"><i class="bi bi-quote"></i></div>
                <blockquote>
                    {!! $websiteSettings['principal_message'] ?? 'Education is not just about textbooks and exams — it is about building character, nurturing curiosity, and preparing young minds to face the world with confidence. At ' . ($settings->school_name ?? 'SHAFIESTA') . ', we are committed to creating an environment where every student discovers their potential and grows into a responsible global citizen.' !!}
                </blockquote>
                <div class="pw-author-name">{{ $websiteSettings['principal_name'] ?? ($settings->principal_name ?? 'The Principal') }}</div>
                <div class="pw-author-title">{{ $settings->school_name ?? 'SHAFIESTA' }}</div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════ TEACHERS ═══════════════ --}}
@if($teachers->count())
<section class="pw-section pw-section-alt">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">Our Team</div>
            <h2>Meet Our Dedicated Teachers</h2>
            <p>Passionate educators committed to shaping the next generation of leaders.</p>
            <div class="pw-accent-line"></div>
        </div>
        <div class="row g-4">
            @foreach($teachers->take(6) as $teacher)
            <div class="col-lg-4 col-md-6">
                <div class="pw-teacher-card pw-animate">
                    <div class="pw-teacher-img-wrap">
                        @if($teacher->photo)
                            <img src="{{ asset('storage/'.$teacher->photo) }}" alt="{{ $teacher->name }}" class="pw-teacher-img" loading="lazy">
                        @else
                            <div class="pw-teacher-placeholder">{{ substr($teacher->name, 0, 1) }}</div>
                        @endif
                    </div>
                    <div class="pw-teacher-info">
                        <h5>{{ $teacher->name }}</h5>
                        <div class="pw-teacher-role">{{ $teacher->designation ?? 'Teacher' }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="pw-text-center pw-mt-4">
            <a href="{{ route('public.teachers') }}" class="pw-btn pw-btn-outline">
                View All Teachers <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════ TESTIMONIALS ═══════════════ --}}
@if(isset($testimonials) && $testimonials->count())
<section class="pw-section">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">Testimonials</div>
            <h2>What Parents Say About Us</h2>
            <p>Hear from our school community about their experience.</p>
            <div class="pw-accent-line"></div>
        </div>
        <div class="row g-4">
            @foreach($testimonials->take(3) as $t)
            <div class="col-md-4">
                <div class="pw-feature pw-animate text-center" style="padding:40px 28px;">
                    @if($t->photo)
                        <img src="{{ asset('storage/'.$t->photo) }}" alt="{{ $t->name }}" style="width:72px;height:72px;border-radius:50%;object-fit:cover;margin:0 auto 16px;border:3px solid var(--pw-secondary-light);">
                    @else
                        <div style="width:72px;height:72px;border-radius:50%;background:var(--pw-secondary-light);color:var(--pw-secondary);display:inline-flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;margin-bottom:16px;">{{ substr($t->name, 0, 1) }}</div>
                    @endif
                    <div style="margin-bottom:14px;">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= $t->rating ? '-fill' : '' }}" style="color:{{ $i <= $t->rating ? '#f59e0b' : '#ddd' }};font-size:0.85rem;"></i>
                        @endfor
                    </div>
                    <p style="font-style:italic;color:var(--pw-text-muted);font-size:0.92rem;line-height:1.7;margin-bottom:20px;">"{{ Str::limit($t->content, 180) }}"</p>
                    <strong style="color:var(--pw-primary);font-size:0.95rem;">{{ $t->name }}</strong>
                    <div style="color:var(--pw-text-muted);font-size:0.82rem;">{{ $t->designation ?? 'Parent' }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════ ACHIEVEMENTS ═══════════════ --}}
@if(isset($achievements) && $achievements->count())
<section class="pw-section pw-section-alt">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">Our Achievements</div>
            <h2>Celebrating Student Excellence</h2>
            <p>Our students consistently achieve outstanding results in academics, sports and cultural activities.</p>
            <div class="pw-accent-line"></div>
        </div>
        <div class="row g-4">
            @foreach($achievements->take(4) as $ach)
            <div class="col-md-3 col-6">
                <div class="pw-feature pw-animate text-center">
                    <div class="pw-feature-icon" style="background:var(--pw-accent-light);color:var(--pw-accent);margin:0 auto 16px;"><i class="bi bi-trophy-fill"></i></div>
                    <h4 style="font-family:var(--pw-font);font-size:0.95rem;">{{ $ach->title }}</h4>
                    <p style="font-size:0.82rem;">{{ $ach->type ?? 'Achievement' }}</p>
                    @if($ach->student)
                        <small style="color:var(--pw-secondary);font-weight:600;">{{ $ach->student->name }}</small>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════ NEWS ═══════════════ --}}
@if($news->count())
<section class="pw-section">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">Latest Updates</div>
            <h2>News & Announcements</h2>
            <p>Stay informed about the latest happenings at our school.</p>
            <div class="pw-accent-line"></div>
        </div>
        <div class="row g-4">
            @foreach($news as $article)
            <div class="col-md-4">
                <div class="pw-news-card pw-animate">
                    @if($article->featured_image)
                        <img src="{{ asset('storage/'.$article->featured_image) }}" alt="{{ $article->title }}" class="pw-news-img" loading="lazy">
                    @else
                        <div class="pw-news-img" style="display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-newspaper" style="font-size:2rem;color:var(--pw-secondary);opacity:0.15;"></i>
                        </div>
                    @endif
                    <div class="pw-news-body">
                        <span class="pw-news-cat">{{ ucfirst($article->category) }}</span>
                        <h5><a href="{{ route('public.news.show', $article) }}">{{ $article->title }}</a></h5>
                        <p class="pw-news-excerpt">{{ Str::limit($article->summary ?? strip_tags($article->content), 100) }}</p>
                        <div class="pw-news-meta">
                            <span>{{ $article->published_at?->format('M d, Y') }}</span>
                            <a href="{{ route('public.news.show', $article) }}" class="pw-read-more">Read More <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════ EVENTS ═══════════════ --}}
@if($events->count())
<section class="pw-section pw-section-alt">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">What's Happening</div>
            <h2>Upcoming Events</h2>
            <p>Join us for exciting events and activities throughout the year.</p>
            <div class="pw-accent-line"></div>
        </div>
        <div class="row g-3">
            @foreach($events as $event)
            <div class="col-md-6">
                <div class="pw-event-card pw-animate">
                    <div class="pw-event-date">
                        <div class="pw-day">{{ $event->event_date->format('d') }}</div>
                        <div class="pw-month">{{ $event->event_date->format('M') }}</div>
                    </div>
                    <div class="pw-event-info">
                        <h5>{{ $event->title }}</h5>
                        <div class="pw-event-meta">
                            @if($event->location)<i class="bi bi-geo-alt"></i> {{ $event->location }}@endif
                            @if($event->start_time) · <i class="bi bi-clock"></i> {{ $event->start_time }}@endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="pw-text-center pw-mt-4">
            <a href="{{ route('public.events') }}" class="pw-btn pw-btn-outline">View All Events <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════ GALLERY ═══════════════ --}}
@if($galleries->count())
<section class="pw-section">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">Gallery</div>
            <h2>Glimpses of Life at {{ $settings->school_name ?? 'SHAFIESTA' }}</h2>
            <p>Moments that define our vibrant school community.</p>
            <div class="pw-accent-line"></div>
        </div>
        <div class="pw-gallery-grid">
            @foreach($galleries->take(8) as $image)
            <div class="pw-gallery-item pw-animate">
                <img src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->title }}" loading="lazy">
                <div class="pw-gallery-overlay">
                    <div class="pw-gallery-overlay-text">{{ $image->title }}</div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="pw-text-center pw-mt-4">
            <a href="{{ route('public.gallery') }}" class="pw-btn pw-btn-outline">View Full Gallery <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════ FACILITIES ═══════════════ --}}
@if($facilities->count())
<section class="pw-section pw-section-alt">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">Our Campus</div>
            <h2>World-Class Facilities</h2>
            <p>Modern infrastructure designed for comprehensive learning and development.</p>
            <div class="pw-accent-line"></div>
        </div>
        <div class="row g-4">
            @foreach($facilities->take(4) as $facility)
            <div class="col-md-6">
                <div class="pw-facility-card pw-animate">
                    @if($facility->image_path)
                        <img src="{{ asset('storage/'.$facility->image_path) }}" alt="{{ $facility->title }}" loading="lazy">
                    @else
                        <div class="pw-facility-placeholder">
                            <i class="bi bi-{{ $facility->icon ?? 'building' }}"></i>
                        </div>
                    @endif
                    <div class="pw-facility-overlay">
                        <h5>{{ $facility->title }}</h5>
                        <p>{{ Str::limit($facility->description, 80) }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="pw-text-center pw-mt-4">
            <a href="{{ route('public.facilities') }}" class="pw-btn pw-btn-outline">Explore All Facilities <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════ NOTICES ═══════════════ --}}
@if(isset($notices) && $notices->count())
<section class="pw-section">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">Notice Board</div>
            <h2>Important Notices</h2>
            <div class="pw-accent-line"></div>
        </div>
        <div class="row g-3">
            @foreach($notices->take(4) as $notice)
            <div class="col-md-6">
                <div class="pw-notice-item pw-animate">
                    <div class="pw-notice-date">
                        <div class="day">{{ $notice->publish_date?->format('d') }}</div>
                        <div class="month">{{ $notice->publish_date?->format('M') }}</div>
                    </div>
                    <div>
                        <h5 style="font-family:var(--pw-font);font-size:0.95rem;font-weight:600;margin-bottom:4px;">{{ $notice->title }}</h5>
                        <small style="color:var(--pw-text-muted);">{{ Str::limit($notice->description, 100) }}</small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════ ADMISSION CTA ═══════════════ --}}
<section class="pw-section pw-section-alt">
    <div class="container">
        <div class="pw-cta pw-animate">
            <h2>Give Your Child a Stronger Start</h2>
            <p>Begin the journey toward knowledge, confidence and excellence at {{ $settings->school_name ?? 'SHAFIESTA' }}.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap" style="position:relative;z-index:1;">
                <a href="{{ route('public.admission') }}" class="pw-btn pw-btn-white pw-btn-lg">
                    <i class="bi bi-pencil-square"></i> Explore Admission
                </a>
                <a href="{{ route('public.contact') }}" class="pw-btn pw-btn-lg" style="background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.25);">
                    <i class="bi bi-telephone"></i> Talk to Us
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════ ADMISSION INQUIRY FORM ═══════════════ --}}
<section class="pw-section" id="admission-form">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">Get Started</div>
            <h2>Online Admission Inquiry</h2>
            <p>Fill out the form below and our admissions team will contact you shortly.</p>
            <div class="pw-accent-line"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if(session('success'))
                    <div class="alert alert-success" style="border-radius:8px;border:none;background:#f0fdf4;color:#166534;padding:16px 20px;">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('public.admission.store') }}" class="pw-form pw-animate">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Student Name *</label>
                            <input type="text" name="student_name" class="form-control" value="{{ old('student_name') }}" placeholder="Enter student's full name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Parent/Guardian Name *</label>
                            <input type="text" name="parent_name" class="form-control" value="{{ old('parent_name') }}" placeholder="Enter parent's name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number *</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Desired Class *</label>
                            <select name="desired_class" class="form-select" required>
                                <option value="">Select Class</option>
                                @foreach($classes ?? [] as $class)
                                    <option value="{{ $class->name }}" {{ old('desired_class') == $class->name ? 'selected' : '' }}>{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Previous School</label>
                            <input type="text" name="previous_school" class="form-control" value="{{ old('previous_school') }}" placeholder="Previous school name">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="3" placeholder="Any additional information...">{{ old('message') }}</textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="pw-btn pw-btn-primary pw-btn-lg" style="width:100%;justify-content:center;">
                                <i class="bi bi-send"></i> Submit Inquiry
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
