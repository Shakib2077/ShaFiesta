<aside class="sf-sidebar">
    <div class="brand">
        <span class="brand-logo">
            @if($logoUrl)<img src="{{ $logoUrl }}" alt="Logo">@else<span class="bi-mortarboard-fill"></span>@endif
        </span>
        <div>
            <div class="brand-name">SHAFIESTA</div>
            <div class="brand-sub">School Management</div>
        </div>
    </div>

    <nav class="sf-nav">
        @php
            $is = fn (string $p) => request()->routeIs($p);
            $go = fn (string $p) => request()->routeIs($p.'*');
        @endphp

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}" class="sf-link {{ $is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
        </a>

        {{-- Students --}}
        <a href="{{ route('students.index') }}" class="sf-link {{ $is('students.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i><span>Students</span>
        </a>

        {{-- Academics --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-acad"
                aria-expanded="{{ $go('academic-years') || $go('classes') || $go('sections') || $go('subjects') || $go('routines') ? 'true' : 'false' }}">
            <i class="bi bi-book-fill"></i><span>Academics</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $go('academic-years') || $go('classes') || $go('sections') || $go('subjects') || $go('routines') ? 'show' : '' }} sf-sub" id="ng-acad">
            <a class="sf-link {{ $is('academic-years.*') || $is('classes.*') || $is('sections.*') ? 'active' : '' }}" href="{{ route('classes.index') }}"><i class="bi bi-easel2"></i><span>Classes & Sections</span></a>
            <a class="sf-link {{ $is('subjects.*') ? 'active' : '' }}" href="{{ route('subjects.index') }}"><i class="bi bi-journal-bookmark"></i><span>Subjects</span></a>
            <a class="sf-link {{ $is('academic-years.*') ? 'active' : '' }}" href="{{ route('academic-years.index') }}"><i class="bi bi-calendar3"></i><span>Academic Years</span></a>
            <a class="sf-link {{ $is('routines.*') ? 'active' : '' }}" href="{{ route('routines.index') }}"><i class="bi bi-calendar-week"></i><span>Routine</span></a>
        </div>

        {{-- Attendance --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-att"
                aria-expanded="{{ $go('attendance') ? 'true' : 'false' }}">
            <i class="bi bi-clipboard2-check-fill"></i><span>Attendance</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $go('attendance') ? 'show' : '' }} sf-sub" id="ng-att">
            <a class="sf-link {{ $is('attendance.mark') ? 'active' : '' }}" href="{{ route('attendance.mark') }}"><i class="bi bi-check2-square"></i><span>Mark Attendance</span></a>
            <a class="sf-link {{ $is('attendance.history') ? 'active' : '' }}" href="{{ route('attendance.history') }}"><i class="bi bi-clock-history"></i><span>History</span></a>
            <a class="sf-link {{ $is('attendance.analytics') ? 'active' : '' }}" href="{{ route('attendance.analytics') }}"><i class="bi bi-graph-up-arrow"></i><span>Analytics</span></a>
        </div>

        {{-- Examination --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-exam"
                aria-expanded="{{ $go('exams') || $go('results') ? 'true' : 'false' }}">
            <i class="bi bi-patch-question-fill"></i><span>Examination</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $go('exams') || $go('results') ? 'show' : '' }} sf-sub" id="ng-exam">
            <a class="sf-link {{ $is('exams.*') ? 'active' : '' }}" href="{{ route('exams.index') }}"><i class="bi bi-journal-text"></i><span>Exams</span></a>
            <a class="sf-link {{ $is('exams.entry') ? 'active' : '' }}" href="{{ route('exams.entry') }}"><i class="bi bi-pencil-square"></i><span>Marks</span></a>
            <a class="sf-link {{ $is('results.*') ? 'active' : '' }}" href="{{ route('results.analytics') }}"><i class="bi bi-trophy"></i><span>Results</span></a>
            <a class="sf-link {{ $is('results.report-card*') ? 'active' : '' }}" href="{{ route('results.batch-report-cards') }}"><i class="bi bi-file-earmark-text"></i><span>Report Cards</span></a>
        </div>

        {{-- Finance --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-fin"
                aria-expanded="{{ $go('finance') || $go('expenses') || $go('salaries') ? 'true' : 'false' }}">
            <i class="bi bi-cash-coin"></i><span>Finance</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $go('finance') || $go('expenses') || $go('salaries') ? 'show' : '' }} sf-sub" id="ng-fin">
            <a class="sf-link {{ $is('finance.dashboard') || $is('finance.structures') || $is('finance.assign') || $is('finance.invoices.fee') ? 'active' : '' }}" href="{{ route('finance.dashboard') }}"><i class="bi bi-speedometer2"></i><span>Fees</span></a>
            <a class="sf-link {{ $is('expenses.*') ? 'active' : '' }}" href="{{ route('expenses.index') }}"><i class="bi bi-cart-dash"></i><span>Expenses</span></a>
            <a class="sf-link {{ $is('salaries.*') ? 'active' : '' }}" href="{{ route('salaries.index') }}"><i class="bi bi-wallet2"></i><span>Salary</span></a>
        </div>

        {{-- Operations --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-ops"
                aria-expanded="{{ $go('library') || $go('transport') || $go('notices') || $go('events') ? 'true' : 'false' }}">
            <i class="bi bi-megaphone-fill"></i><span>Operations</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $go('library') || $go('transport') || $go('notices') || $go('events') ? 'show' : '' }} sf-sub" id="ng-ops">
            <a class="sf-link {{ $is('library.*') ? 'active' : '' }}" href="{{ route('library.index') }}"><i class="bi bi-journal-richtext"></i><span>Library</span></a>
            <a class="sf-link {{ $is('transport.*') ? 'active' : '' }}" href="{{ route('transport.index') }}"><i class="bi bi-bus-front"></i><span>Transport</span></a>
            <a class="sf-link {{ $is('notices.*') ? 'active' : '' }}" href="{{ route('notices.index') }}"><i class="bi bi-bullhorn"></i><span>Notices</span></a>
            <a class="sf-link {{ $is('events.*') ? 'active' : '' }}" href="{{ route('events.index') }}"><i class="bi bi-calendar-event"></i><span>Events</span></a>
        </div>

        {{-- Website Content --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-web"
                aria-expanded="{{ $go('admin.news') || $go('admin.gallery') || $go('admin.videos') || $go('admin.facilities') || $go('admin.downloads') || $go('admin.inquiries') || $go('admin.messages') || $go('admin.website-settings') ? 'true' : 'false' }}">
            <i class="bi bi-globe2"></i><span>Website</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $go('admin.news') || $go('admin.gallery') || $go('admin.videos') || $go('admin.facilities') || $go('admin.downloads') || $go('admin.inquiries') || $go('admin.messages') || $go('admin.website-settings') || $go('admin.hero-sliders') || $go('admin.statistics') || $go('admin.why-choose-us') || $go('admin.testimonials') ? 'show' : '' }} sf-sub" id="ng-web">
            <a class="sf-link {{ $is('admin.website-settings.*') ? 'active' : '' }}" href="{{ route('admin.website-settings.index') }}"><i class="bi bi-gear-wide-connected"></i><span>Settings</span></a>
            <a class="sf-link {{ $is('admin.hero-sliders.*') ? 'active' : '' }}" href="{{ route('admin.hero-sliders.index') }}"><i class="bi bi-images"></i><span>Hero Sliders</span></a>
            <a class="sf-link {{ $is('admin.statistics.*') ? 'active' : '' }}" href="{{ route('admin.statistics.index') }}"><i class="bi bi-bar-chart-line"></i><span>Statistics</span></a>
            <a class="sf-link {{ $is('admin.why-choose-us.*') ? 'active' : '' }}" href="{{ route('admin.why-choose-us.index') }}"><i class="bi bi-star"></i><span>Why Choose Us</span></a>
            <a class="sf-link {{ $is('admin.testimonials.*') ? 'active' : '' }}" href="{{ route('admin.testimonials.index') }}"><i class="bi bi-chat-quote"></i><span>Testimonials</span></a>
            <a class="sf-link {{ $is('admin.news.*') ? 'active' : '' }}" href="{{ route('admin.news.index') }}"><i class="bi bi-newspaper"></i><span>News</span></a>
            <a class="sf-link {{ $is('admin.gallery.*') ? 'active' : '' }}" href="{{ route('admin.gallery.index') }}"><i class="bi bi-images"></i><span>Gallery</span></a>
            <a class="sf-link {{ $is('admin.videos.*') ? 'active' : '' }}" href="{{ route('admin.videos.index') }}"><i class="bi bi-play-btn"></i><span>Videos</span></a>
            <a class="sf-link {{ $is('admin.facilities.*') ? 'active' : '' }}" href="{{ route('admin.facilities.index') }}"><i class="bi bi-building"></i><span>Facilities</span></a>
            <a class="sf-link {{ $is('admin.downloads.*') ? 'active' : '' }}" href="{{ route('admin.downloads.index') }}"><i class="bi bi-download"></i><span>Downloads</span></a>
            <a class="sf-link {{ $is('admin.inquiries.*') ? 'active' : '' }}" href="{{ route('admin.inquiries.index') }}"><i class="bi bi-clipboard-data"></i><span>Admission Inquiries</span></a>
            <a class="sf-link {{ $is('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}"><i class="bi bi-envelope-paper"></i><span>Contact Messages</span></a>
        </div>

        {{-- Reports --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-rpt"
                aria-expanded="{{ $go('reports') || $go('search') ? 'true' : 'false' }}">
            <i class="bi bi-bar-chart-line-fill"></i><span>Reports</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $go('reports') || $go('search') ? 'show' : '' }} sf-sub" id="ng-rpt">
            <a class="sf-link {{ $is('reports.center') ? 'active' : '' }}" href="{{ route('reports.center') }}"><i class="bi bi-file-earmark-bar-graph"></i><span>Reports Center</span></a>
            <a class="sf-link {{ $is('reports.monthly*') ? 'active' : '' }}" href="{{ route('reports.monthly') }}"><i class="bi bi-calendar-month"></i><span>Monthly Report</span></a>
            <a class="sf-link {{ $is('search.*') ? 'active' : '' }}" href="{{ route('search.index') }}"><i class="bi bi-search"></i><span>Student Finder</span></a>
        </div>

        {{-- Settings --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-set"
                aria-expanded="{{ $go('settings') || $go('grading-rules') || $go('system') || $go('health') || $go('calendar') || $go('conflicts') || $go('bulk') || $go('documents') || $go('alerts') || $go('performance') || $go('import') || $go('quality') ? 'true' : 'false' }}">
            <i class="bi bi-gear-fill"></i><span>Settings</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $go('settings') || $go('grading-rules') || $go('system') || $go('health') || $go('calendar') || $go('conflicts') || $go('bulk') || $go('documents') || $go('alerts') || $go('performance') || $go('import') || $go('quality') ? 'show' : '' }} sf-sub" id="ng-set">
            <a class="sf-link {{ $is('settings.index') ? 'active' : '' }}" href="{{ route('settings.index') }}"><i class="bi bi-sliders"></i><span>School Settings</span></a>
            <a class="sf-link {{ $is('grading-rules.*') ? 'active' : '' }}" href="{{ route('grading-rules.index') }}"><i class="bi bi-award"></i><span>Grading Rules</span></a>
            <a class="sf-link {{ $is('health.*') ? 'active' : '' }}" href="{{ route('health.index') }}"><i class="bi bi-heart-pulse"></i><span>Class Health</span></a>
            <a class="sf-link {{ $is('calendar.*') ? 'active' : '' }}" href="{{ route('calendar.index') }}"><i class="bi bi-calendar3"></i><span>Calendar</span></a>
            <a class="sf-link {{ $is('conflicts.*') ? 'active' : '' }}" href="{{ route('conflicts.summary') }}"><i class="bi bi-shield-exclamation"></i><span>Conflict Center</span></a>
            <a class="sf-link {{ $is('bulk.*') ? 'active' : '' }}" href="{{ route('bulk.index') }}"><i class="bi bi-stack"></i><span>Bulk Operations</span></a>
            <a class="sf-link {{ $is('documents.*') ? 'active' : '' }}" href="{{ route('documents.certificates') }}"><i class="bi bi-file-earmark-medical"></i><span>Documents</span></a>
            <a class="sf-link {{ $is('alerts.*') || $is('performance.*') ? 'active' : '' }}" href="{{ route('alerts.center') }}"><i class="bi bi-lightning-charge"></i><span>Smart Tools</span></a>
        </div>
    </nav>

    <div class="sf-sidebar-footer">
        <span class="dot"></span>
        <span><b>SHAFIESTA v2.0</b> · {{ now()->format('Y') }}</span>
    </div>
</aside>
