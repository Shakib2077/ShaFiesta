<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Students
        Schema::table('students', function (Blueprint $bl) {
            if (!Schema::hasIndex('students', 'students_admission_number_index')) $bl->index('admission_number');
            if (!Schema::hasIndex('students', 'students_gender_index')) $bl->index('gender');
            if (!Schema::hasIndex('students', 'students_name_index')) $bl->index('name');
            if (!Schema::hasIndex('students', 'students_created_at_index')) $bl->index('created_at');
            if (!Schema::hasIndex('students', 'students_status_class_id_section_id_index')) $bl->index(['status', 'class_id', 'section_id']);
        });

        // Attendances
        Schema::table('attendances', function (Blueprint $bl) {
            if (!Schema::hasIndex('attendances', 'attendances_class_id_section_id_date_index')) $bl->index(['class_id', 'section_id', 'date']);
            if (!Schema::hasIndex('attendances', 'attendances_academic_year_id_date_index')) $bl->index(['academic_year_id', 'date']);
            if (!Schema::hasIndex('attendances', 'attendances_student_id_status_index')) $bl->index(['student_id', 'status']);
        });

        // Marks
        Schema::table('marks', function (Blueprint $bl) {
            if (!Schema::hasIndex('marks', 'marks_student_id_exam_id_index')) $bl->index(['student_id', 'exam_id']);
            if (!Schema::hasIndex('marks', 'marks_subject_id_index')) $bl->index('subject_id');
        });

        // Fee Invoices
        Schema::table('fee_invoices', function (Blueprint $bl) {
            if (!Schema::hasIndex('fee_invoices', 'fee_invoices_status_index')) $bl->index('status');
            if (!Schema::hasIndex('fee_invoices', 'fee_invoices_student_id_index')) $bl->index('student_id');
            if (!Schema::hasIndex('fee_invoices', 'fee_invoices_academic_year_id_index')) $bl->index('academic_year_id');
            if (!Schema::hasIndex('fee_invoices', 'fee_invoices_created_at_index')) $bl->index('created_at');
        });

        // Fee Payments
        Schema::table('fee_payments', function (Blueprint $bl) {
            if (!Schema::hasIndex('fee_payments', 'fee_payments_paid_on_index')) $bl->index('paid_on');
            if (!Schema::hasIndex('fee_payments', 'fee_payments_invoice_id_amount_index')) $bl->index(['invoice_id', 'amount']);
        });

        // Fee Assignments
        Schema::table('fee_assignments', function (Blueprint $bl) {
            if (!Schema::hasIndex('fee_assignments', 'fee_assignments_student_id_status_index')) $bl->index(['student_id', 'status']);
        });

        // Book Issues
        Schema::table('book_issues', function (Blueprint $bl) {
            if (!Schema::hasIndex('book_issues', 'book_issues_return_date_index')) $bl->index('return_date');
        });

        // News
        Schema::table('news', function (Blueprint $bl) {
            if (!Schema::hasIndex('news', 'news_is_published_published_at_index')) $bl->index(['is_published', 'published_at']);
            if (!Schema::hasIndex('news', 'news_slug_index')) $bl->index('slug');
        });

        // Notices
        Schema::table('notices', function (Blueprint $bl) {
            if (!Schema::hasIndex('notices', 'notices_is_published_publish_date_index')) $bl->index(['is_published', 'publish_date']);
        });

        // Events
        Schema::table('events', function (Blueprint $bl) {
            if (!Schema::hasIndex('events', 'events_event_date_index')) $bl->index('event_date');
        });

        // Gallery Images
        Schema::table('gallery_images', function (Blueprint $bl) {
            if (!Schema::hasIndex('gallery_images', 'gallery_images_is_published_sort_order_index')) $bl->index(['is_published', 'sort_order']);
            if (!Schema::hasIndex('gallery_images', 'gallery_images_category_index')) $bl->index('category');
        });

        // Videos
        Schema::table('videos', function (Blueprint $bl) {
            if (!Schema::hasIndex('videos', 'videos_is_published_sort_order_index')) $bl->index(['is_published', 'sort_order']);
        });

        // Facilities
        Schema::table('facilities', function (Blueprint $bl) {
            if (!Schema::hasIndex('facilities', 'facilities_is_published_sort_order_index')) $bl->index(['is_published', 'sort_order']);
        });

        // Downloads
        Schema::table('downloads', function (Blueprint $bl) {
            if (!Schema::hasIndex('downloads', 'downloads_is_published_category_index')) $bl->index(['is_published', 'category']);
        });

        // Certificates
        Schema::table('certificates', function (Blueprint $bl) {
            if (!Schema::hasIndex('certificates', 'certificates_certificate_number_index')) $bl->index('certificate_number');
            if (!Schema::hasIndex('certificates', 'certificates_student_id_index')) $bl->index('student_id');
        });

        // Documents
        Schema::table('documents', function (Blueprint $bl) {
            if (!Schema::hasIndex('documents', 'documents_documentable_type_documentable_id_index')) $bl->index(['documentable_type', 'documentable_id']);
        });

        // Exams
        Schema::table('exams', function (Blueprint $bl) {
            if (!Schema::hasIndex('exams', 'exams_class_id_index')) $bl->index('class_id');
            if (!Schema::hasIndex('exams', 'exams_status_starts_on_index')) $bl->index(['status', 'starts_on']);
        });

        // Exam Subjects
        Schema::table('exam_subjects', function (Blueprint $bl) {
            if (!Schema::hasIndex('exam_subjects', 'exam_subjects_exam_id_index')) $bl->index('exam_id');
            if (!Schema::hasIndex('exam_subjects', 'exam_subjects_subject_id_index')) $bl->index('subject_id');
        });

        // Routines
        Schema::table('routines', function (Blueprint $bl) {
            if (!Schema::hasIndex('routines', 'routines_teacher_id_index')) $bl->index('teacher_id');
            if (!Schema::hasIndex('routines', 'routines_day_academic_year_id_index')) $bl->index(['day', 'academic_year_id']);
        });

        // Bus Assignments
        Schema::table('bus_assignments', function (Blueprint $bl) {
            if (!Schema::hasIndex('bus_assignments', 'bus_assignments_student_id_index')) $bl->index('student_id');
            if (!Schema::hasIndex('bus_assignments', 'bus_assignments_bus_id_index')) $bl->index('bus_id');
        });

        // Student Activities
        Schema::table('student_activities', function (Blueprint $bl) {
            if (!Schema::hasIndex('student_activities', 'student_activities_student_id_created_at_index')) $bl->index(['student_id', 'created_at']);
        });

        // Student Status Histories
        Schema::table('student_status_histories', function (Blueprint $bl) {
            if (!Schema::hasIndex('student_status_histories', 'student_status_histories_student_id_index')) $bl->index('student_id');
        });

        // Promotions
        Schema::table('promotions', function (Blueprint $bl) {
            if (!Schema::hasIndex('promotions', 'promotions_student_id_index')) $bl->index('student_id');
            if (!Schema::hasIndex('promotions', 'promotions_academic_year_id_index')) $bl->index('academic_year_id');
        });

        // Sections
        Schema::table('sections', function (Blueprint $bl) {
            if (!Schema::hasIndex('sections', 'sections_class_id_index')) $bl->index('class_id');
        });

        // Subjects
        Schema::table('subjects', function (Blueprint $bl) {
            if (!Schema::hasIndex('subjects', 'subjects_class_id_index')) $bl->index('class_id');
        });

        // Notifications
        Schema::table('notifications', function (Blueprint $bl) {
            if (!Schema::hasIndex('notifications', 'notifications_user_id_read_at_index')) $bl->index(['user_id', 'read_at']);
        });

        // Grading Rules
        Schema::table('grading_rules', function (Blueprint $bl) {
            if (!Schema::hasIndex('grading_rules', 'grading_rules_is_default_index')) $bl->index('is_default');
        });

        // Grading Rule Items
        Schema::table('grading_rule_items', function (Blueprint $bl) {
            if (!Schema::hasIndex('grading_rule_items', 'grading_rule_items_grading_rule_id_index')) $bl->index('grading_rule_id');
        });

        // Saved Filters
        Schema::table('saved_filters', function (Blueprint $bl) {
            if (!Schema::hasIndex('saved_filters', 'saved_filters_user_id_index')) $bl->index('user_id');
        });

        // Admission Inquiries
        Schema::table('admission_inquiries', function (Blueprint $bl) {
            if (!Schema::hasIndex('admission_inquiries', 'admission_inquiries_status_index')) $bl->index('status');
        });

        // Contact Messages
        Schema::table('contact_messages', function (Blueprint $bl) {
            if (!Schema::hasIndex('contact_messages', 'contact_messages_status_index')) $bl->index('status');
        });

        // Website Settings
        Schema::table('website_settings', function (Blueprint $bl) {
            if (!Schema::hasIndex('website_settings', 'website_settings_key_index')) $bl->index('key');
        });
    }

    public function down(): void
    {
        // Idempotent migration — safe to skip down()
    }
};
