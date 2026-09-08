<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Event;
use App\Models\Facility;
use App\Models\GalleryImage;
use App\Models\HeroSlider;
use App\Models\News;
use App\Models\Notice;
use App\Models\SchoolStatistic;
use App\Models\Setting;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\WebsiteSetting;
use App\Models\WhyChooseUs;

class HomeController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        $websiteSettings = WebsiteSetting::getAll();

        // Dynamic content from admin
        $heroSlides = HeroSlider::active()->get();
        $statistics = SchoolStatistic::active()->get();
        $whyChooseUs = WhyChooseUs::active()->get();
        $testimonials = Testimonial::published()->take(6)->get();

        // Existing content
        $news = News::where('is_published', true)->latest('published_at')->take(3)->get();
        $events = Event::where('event_date', '>=', today())->orderBy('event_date')->take(4)->get();
        $teachers = Teacher::where('status', 'active')->take(6)->get();
        $galleries = GalleryImage::where('is_published', true)->latest()->take(8)->get();
        $achievements = Achievement::with('student:id,name,photo,student_id')->latest('created_at')->take(4)->get();
        $facilities = Facility::where('is_published', true)->orderBy('sort_order')->take(4)->get();
        $notices = Notice::where('is_published', true)->latest('publish_date')->take(5)->get();

        // KPIs for stats (fallback if no statistics configured)
        $kpis = [
            'students' => \App\Models\Student::whereIn('status', ['active', 'admitted', 'promoted'])->count(),
            'teachers' => Teacher::where('status', 'active')->count(),
            'classes' => \App\Models\SchoolClass::count(),
        ];

        return view('public.home', compact(
            'settings', 'websiteSettings', 'heroSlides', 'statistics', 'whyChooseUs', 'testimonials',
            'news', 'events', 'teachers', 'galleries', 'achievements', 'facilities', 'notices', 'kpis'
        ));
    }
}
