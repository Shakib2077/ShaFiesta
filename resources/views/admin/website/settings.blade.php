@extends('layouts.app')
@section('title', 'Website Settings')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Website Settings</h1>
        <p class="page-sub">Configure the public-facing website content and settings</p>
    </div>
    <a href="/" target="_blank" class="btn btn-outline-success"><i class="bi bi-eye"></i> Preview Website</a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<form method="POST" action="{{ route('admin.website-settings.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-home"><i class="bi bi-house"></i> Homepage</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-about"><i class="bi bi-info-circle"></i> About</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-contact"><i class="bi bi-telephone"></i> Contact</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-social"><i class="bi bi-share"></i> Social</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-seo"><i class="bi bi-search"></i> SEO</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-admission"><i class="bi bi-clipboard-check"></i> Admission</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-footer"><i class="bi bi-layout-text-window"></i> Footer</button></li>
    </ul>

    <div class="tab-content">
        {{-- Homepage Tab --}}
        <div class="tab-pane fade show active" id="tab-home">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="sf-card">
                        <div class="card-header"><i class="bi bi-image"></i> Hero Section</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Announcement Bar</label>
                                <input type="text" name="announcement" class="form-control" value="{{ $settings['announcement'] ?? '' }}" placeholder="Admission Open for Academic Year 2026">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hero Title</label>
                                <input type="text" name="hero_title" class="form-control" value="{{ $settings['hero_title'] ?? '' }}" placeholder="Building Bright Minds for a Better Future">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hero Subtitle</label>
                                <textarea name="hero_subtitle" class="form-control" rows="2">{{ $settings['hero_subtitle'] ?? '' }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hero Background Image</label>
                                <input type="file" name="hero_image_file" class="form-control" accept="image/*">
                                @if($settings['hero_image'] ?? null)
                                    <img src="{{ asset('storage/'.$settings['hero_image']) }}" class="mt-2" style="width:100%;max-height:200px;object-fit:cover;border-radius:8px;">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="sf-card">
                        <div class="card-header"><i class="bi bi-person-badge"></i> Principal Message</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Principal Name</label>
                                <input type="text" name="principal_name" class="form-control" value="{{ $settings['principal_name'] ?? '' }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Principal Photo</label>
                                <input type="file" name="principal_photo_file" class="form-control" accept="image/*">
                                @if($settings['principal_photo'] ?? null)
                                    <img src="{{ asset('storage/'.$settings['principal_photo']) }}" class="mt-2" style="width:80px;height:80px;object-fit:cover;border-radius:50%;">
                                @endif
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Principal Message</label>
                                <textarea name="principal_message" class="form-control" rows="4">{{ $settings['principal_message'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="sf-card mt-4">
                        <div class="card-header"><i class="bi bi-chat-quote"></i> Welcome</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Welcome Message</label>
                                <textarea name="welcome_message" class="form-control" rows="3">{{ $settings['welcome_message'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- About Tab --}}
        <div class="tab-pane fade" id="tab-about">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="sf-card">
                        <div class="card-header"><i class="bi bi-book"></i> History</div>
                        <div class="card-body">
                            <textarea name="about_history" class="form-control" rows="6">{{ $settings['about_history'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="sf-card mb-4">
                        <div class="card-header"><i class="bi bi-bullseye"></i> Mission</div>
                        <div class="card-body">
                            <textarea name="about_mission" class="form-control" rows="4">{{ $settings['about_mission'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="sf-card mb-4">
                        <div class="card-header"><i class="bi bi-eye"></i> Vision</div>
                        <div class="card-body">
                            <textarea name="about_vision" class="form-control" rows="4">{{ $settings['about_vision'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="sf-card">
                        <div class="card-header"><i class="bi bi-heart"></i> Core Values</div>
                        <div class="card-body">
                            <textarea name="about_values" class="form-control" rows="4">{{ $settings['about_values'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Contact Tab --}}
        <div class="tab-pane fade" id="tab-contact">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="sf-card">
                        <div class="card-header"><i class="bi bi-telephone"></i> Contact Information</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="contact_phone" class="form-control" value="{{ $settings['contact_phone'] ?? '' }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="contact_email" class="form-control" value="{{ $settings['contact_email'] ?? '' }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="contact_address" class="form-control" rows="2">{{ $settings['contact_address'] ?? '' }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Emergency Contact</label>
                                <input type="text" name="emergency_contact" class="form-control" value="{{ $settings['emergency_contact'] ?? '' }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Office Hours</label>
                                <input type="text" name="office_hours" class="form-control" value="{{ $settings['office_hours'] ?? 'Sunday – Thursday: 8:00 AM – 4:00 PM' }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="sf-card">
                        <div class="card-header"><i class="bi bi-map"></i> Google Maps</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Google Maps Embed URL</label>
                                <textarea name="google_maps_embed" class="form-control" rows="4" placeholder="Paste Google Maps embed URL here...">{{ $settings['google_maps_embed'] ?? '' }}</textarea>
                                <small class="text-muted">Go to Google Maps → Share → Embed → copy the src URL</small>
                            </div>
                            @if($settings['google_maps_embed'] ?? null)
                                <iframe src="{{ $settings['google_maps_embed'] }}" width="100%" height="250" style="border:0;border-radius:8px;" allowfullscreen="" loading="lazy"></iframe>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Social Media Tab --}}
        <div class="tab-pane fade" id="tab-social">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="sf-card">
                        <div class="card-header"><i class="bi bi-share"></i> Social Media Links</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-facebook" style="color:#1877F2"></i> Facebook URL</label>
                                <input type="url" name="facebook_url" class="form-control" value="{{ $settings['facebook_url'] ?? '' }}" placeholder="https://facebook.com/...">
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-youtube" style="color:#FF0000"></i> YouTube URL</label>
                                <input type="url" name="youtube_url" class="form-control" value="{{ $settings['youtube_url'] ?? '' }}" placeholder="https://youtube.com/...">
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-instagram" style="color:#E4405F"></i> Instagram URL</label>
                                <input type="url" name="instagram_url" class="form-control" value="{{ $settings['instagram_url'] ?? '' }}" placeholder="https://instagram.com/...">
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-linkedin" style="color:#0A66C2"></i> LinkedIn URL</label>
                                <input type="url" name="linkedin_url" class="form-control" value="{{ $settings['linkedin_url'] ?? '' }}" placeholder="https://linkedin.com/...">
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-whatsapp" style="color:#25D366"></i> WhatsApp Number</label>
                                <input type="text" name="whatsapp_number" class="form-control" value="{{ $settings['whatsapp_number'] ?? '' }}" placeholder="8801XXXXXXXXX">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SEO Tab --}}
        <div class="tab-pane fade" id="tab-seo">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="sf-card">
                        <div class="card-header"><i class="bi bi-search"></i> SEO Settings</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Meta Title</label>
                                <input type="text" name="meta_title" class="form-control" value="{{ $settings['meta_title'] ?? '' }}" placeholder="SHAFIESTA School - Premier Educational Institution">
                                <small class="text-muted">Recommended: 50-60 characters</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Meta Description</label>
                                <textarea name="meta_description" class="form-control" rows="3" placeholder="SHAFIESTA is a premier educational institution...">{{ $settings['meta_description'] ?? '' }}</textarea>
                                <small class="text-muted">Recommended: 150-160 characters</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Meta Keywords</label>
                                <input type="text" name="meta_keywords" class="form-control" value="{{ $settings['meta_keywords'] ?? '' }}" placeholder="school, education, bangladesh, shafiesta">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Admission Tab --}}
        <div class="tab-pane fade" id="tab-admission">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="sf-card">
                        <div class="card-header"><i class="bi bi-clipboard-check"></i> Admission Information</div>
                        <div class="card-body">
                            <div class="form-check form-switch mb-3">
                                <input type="checkbox" name="admission_open" class="form-check-input" id="admissionOpen" {{ ($settings['admission_open'] ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="admissionOpen">Admission Currently Open</label>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Admission Information</label>
                                <textarea name="admission_info" class="form-control" rows="6">{{ $settings['admission_info'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer Tab --}}
        <div class="tab-pane fade" id="tab-footer">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="sf-card">
                        <div class="card-header"><i class="bi bi-layout-text-window"></i> Footer Settings</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Footer Description</label>
                                <textarea name="footer_text" class="form-control" rows="3">{{ $settings['footer_text'] ?? '' }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Copyright Text</label>
                                <input type="text" name="footer_copyright" class="form-control" value="{{ $settings['footer_copyright'] ?? '' }}" placeholder="All Rights Reserved">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check-lg"></i> Save All Settings</button>
    </div>
</form>
@endsection
