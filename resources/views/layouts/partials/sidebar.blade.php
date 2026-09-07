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
            $groupOpen = fn (string $prefix) => request()->routeIs($prefix.'*');
        @endphp

        <div class="nav-group-label">Main</div>

        <a href="{{ route('dashboard') }}" class="sf-link {{ $is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
        </a>

        <div class="nav-group-label">Administration</div>

        {{-- Students --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-students"
                aria-expanded="{{ $groupOpen('students') ? 'true' : 'false' }}">
            <i class="bi bi-people-fill"></i><span>Students</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $groupOpen('students') ? 'show' : '' }} sf-sub" id="ng-students">
            <a class="sf-link {{ $is('students.index') ? 'active' : '' }}" href="{{ route('students.index') }}"><i class="bi bi-list-ul"></i><span>All Students</span></a>
            <a class="sf-link {{ $is('students.create') ? 'active' : '' }}" href="{{ route('students.create') }}"><i class="bi bi-person-plus"></i><span>Add Student</span></a>
            <a class="sf-link {{ $is('students.promote') ? 'active' : '' }}" href="{{ route('students.promote') }}"><i class="bi bi-arrow-up-circle"></i><span>Promote Students</span></a>
            <a class="sf-link {{ $is('students.trash') ? 'active' : '' }}" href="{{ route('students.trash') }}"><i class="bi bi-trash3"></i><span>Recycle Bin</span></a>
        </div>

        {{-- Academics --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-academics"
                aria-expanded="{{ $groupOpen('academic') ? 'true' : 'false' }}">
            <i class="bi bi-book-fill"></i><span>Academics</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $groupOpen('academic') ? 'show' : '' }} sf-sub" id="ng-academics">
            <a class="sf-link {{ $is('academic-years.*') ? 'active' : '' }}" href="{{ route('academic-years.index') }}"><i class="bi bi-calendar2-range"></i><span>Academic Years</span></a>
            <a class="sf-link {{ $is('classes.*') ? 'active' : '' }}" href="{{ route('classes.index') }}"><i class="bi bi-easel2"></i><span>Classes</span></a>
            <a class="sf-link {{ $is('sections.*') ? 'active' : '' }}" href="{{ route('sections.index') }}"><i class="bi bi-diagram-3"></i><span>Sections</span></a>
            <a class="sf-link {{ $is('subjects.*') ? 'active' : '' }}" href="{{ route('subjects.index') }}"><i class="bi bi-journal-bookmark"></i><span>Subjects</span></a>
            <a class="sf-link {{ $is('routines.*') ? 'active' : '' }}" href="{{ route('routines.index') }}"><i class="bi bi-calendar-week"></i><span>Class Routine</span></a>
        </div>

        {{-- Attendance --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-attendance"
                aria-expanded="{{ $groupOpen('attendance') ? 'true' : 'false' }}">
            <i class="bi bi-clipboard2-check-fill"></i><span>Attendance</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $groupOpen('attendance') ? 'show' : '' }} sf-sub" id="ng-attendance">
            <a class="sf-link {{ $is('attendance.mark') ? 'active' : '' }}" href="{{ route('attendance.mark') }}"><i class="bi bi-check2-square"></i><span>Mark Attendance</span></a>
            <a class="sf-link {{ $is('attendance.history') ? 'active' : '' }}" href="{{ route('attendance.history') }}"><i class="bi bi-clock-history"></i><span>Attendance History</span></a>
            <a class="sf-link {{ $is('attendance.reports.*') ? 'active' : '' }}" href="{{ route('attendance.reports') }}"><i class="bi bi-file-earmark-bar-graph"></i><span>Reports</span></a>
            <a class="sf-link {{ $is('attendance.analytics') ? 'active' : '' }}" href="{{ route('attendance.analytics') }}"><i class="bi bi-graph-up-arrow"></i><span>Analytics</span></a>
        </div>

        {{-- Examination --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-exam"
                aria-expanded="{{ $groupOpen('exams') ? 'true' : 'false' }}">
            <i class="bi bi-patch-question-fill"></i><span>Examination</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $groupOpen('exams') ? 'show' : '' }} sf-sub" id="ng-exam">
            <a class="sf-link {{ $is('exams.index') ? 'active' : '' }}" href="{{ route('exams.index') }}"><i class="bi bi-journal-text"></i><span>Exams</span></a>
            <a class="sf-link {{ $is('exams.entry') ? 'active' : '' }}" href="{{ route('exams.entry') }}"><i class="bi bi-pencil-square"></i><span>Enter Marks</span></a>
            <a class="sf-link {{ $is('results.*') ? 'active' : '' }}" href="{{ route('results.analytics') }}"><i class="bi bi-graph-up-arrow"></i><span>Result Analytics</span></a>
        </div>

        {{-- Finance --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-finance"
                aria-expanded="{{ $groupOpen('finance') ? 'true' : 'false' }}">
            <i class="bi bi-cash-coin"></i><span>Finance</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $groupOpen('finance') ? 'show' : '' }} sf-sub" id="ng-finance">
            <a class="sf-link {{ $is('finance.dashboard') ? 'active' : '' }}" href="{{ route('finance.dashboard') }}"><i class="bi bi-speedometer2"></i><span>Finance Dashboard</span></a>
            <a class="sf-link {{ $is('finance.structures*') ? 'active' : '' }}" href="{{ route('finance.structures') }}"><i class="bi bi-cash-stack"></i><span>Fee Structures</span></a>
            <a class="sf-link {{ $is('finance.invoices.fee') ? 'active' : '' }}" href="{{ route('finance.invoices.fee') }}"><i class="bi bi-receipt"></i><span>Fee Invoices</span></a>
            <a class="sf-link {{ $is('expenses.*') ? 'active' : '' }}" href="{{ route('expenses.index') }}"><i class="bi bi-cart-dash"></i><span>Expenses</span></a>
            <a class="sf-link {{ $is('salaries.*') ? 'active' : '' }}" href="{{ route('salaries.index') }}"><i class="bi bi-wallet2"></i><span>Salaries</span></a>
            <a class="sf-link {{ $is('finance.generate') ? 'active' : '' }}" href="{{ route('finance.generate') }}"><i class="bi bi-plus-circle"></i><span>Generate Invoices</span></a>
        </div>

        {{-- Operations --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-operations"
                aria-expanded="{{ $groupOpen('notices') || $groupOpen('events') || $groupOpen('library') ? 'true' : 'false' }}">
            <i class="bi bi-megaphone-fill"></i><span>Operations</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $groupOpen('notices') || $groupOpen('events') || $groupOpen('library') ? 'show' : '' }} sf-sub" id="ng-operations">
            <a class="sf-link {{ $is('notices.*') ? 'active' : '' }}" href="{{ route('notices.index') }}"><i class="bi bi-bullhorn"></i><span>Notices</span></a>
            <a class="sf-link {{ $is('events.*') ? 'active' : '' }}" href="{{ route('events.index') }}"><i class="bi bi-calendar-event"></i><span>Events</span></a>
            <a class="sf-link {{ $is('library.*') ? 'active' : '' }}" href="{{ route('library.index') }}"><i class="bi bi-journal-richtext"></i><span>Library</span></a>
            <a class="sf-link {{ $is('transport.*') ? 'active' : '' }}" href="{{ route('transport.index') }}"><i class="bi bi-bus-front"></i><span>Transport</span></a>
        </div>

        {{-- Reports --}}
        <a href="{{ route('reports.center') }}" class="sf-link {{ $is('reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill"></i><span>Reports</span>
        </a>

        <a href="{{ route('analytics.index') }}" class="sf-link {{ $is('analytics.*') ? 'active' : '' }}">
            <i class="bi bi-lightning-charge-fill"></i><span>Analytics</span>
        </a>

        <div class="nav-group-label">System</div>

        {{-- Settings --}}
        <button class="sf-link sf-group" data-bs-toggle="collapse" data-bs-target="#ng-settings"
                aria-expanded="{{ $groupOpen('settings') ? 'true' : 'false' }}">
            <i class="bi bi-gear-fill"></i><span>Settings</span>
            <i class="bi bi-chevron-down chev"></i>
        </button>
        <div class="collapse {{ $groupOpen('settings') ? 'show' : '' }} sf-sub" id="ng-settings">
            <a class="sf-link {{ $is('settings.index') ? 'active' : '' }}" href="{{ route('settings.index') }}"><i class="bi bi-sliders"></i><span>School Settings</span></a>
            <a class="sf-link {{ $is('grading-rules.*') ? 'active' : '' }}" href="{{ route('grading-rules.index') }}"><i class="bi bi-award"></i><span>Grading Rules</span></a>
        </div>
    </nav>

    <div class="sf-sidebar-footer">
        <span class="dot"></span>
        <span><b>SHAFIESTA v1.0</b> · {{ now()->format('Y') }}</span>
    </div>
</aside>
