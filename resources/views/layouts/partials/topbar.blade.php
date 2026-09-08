<header class="sf-topbar">
    <div class="sf-topbar-inner">
        <button type="button" class="icon-btn d-lg-none" data-sidebar-toggle aria-label="Toggle navigation">
            <i class="bi bi-list"></i>
        </button>

        <div class="d-none d-sm-block">
            <div class="fw-bold text-dark" style="font-size:.92rem">@yield('title', 'Dashboard')</div>
            <div class="text-soft fs-8">{{ optional(now())->format('l, F j, Y') }}</div>
        </div>

        <div class="ms-auto d-flex align-items-center gap-2">
            {{-- Global Search --}}
            <div class="dropdown" id="globalSearch">
                <div class="input-group input-group-sm" style="width:220px">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control border-start-0" id="globalSearchInput" placeholder="Search…" autocomplete="off">
                </div>
                <div class="dropdown-menu dropdown-menu-end p-0" style="width:360px;max-height:400px;overflow-y:auto" id="globalSearchResults"></div>
            </div>

            {{-- Theme & Language switcher --}}
            @include('layouts.partials.locale-switcher')

            {{-- View Website link --}}
            <a href="{{ route('public.home') }}" target="_blank" class="btn btn-sm btn-soft-primary d-none d-md-inline-flex align-items-center gap-1">
                <i class="bi bi-globe2"></i> View Website
            </a>

            {{-- Academic year badge --}}
            <span class="d-none d-md-inline-flex align-items-center gap-1 badge text-bg-light border fs-8 px-2 py-1">
                <i class="bi bi-calendar3"></i> {{ optional(current_academic_year())->name ?? '—' }}
            </span>

            {{-- Notifications --}}
            <div class="dropdown">
                <button class="icon-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-label="Notifications">
                    <i class="bi bi-bell"></i>
                    @if($unreadCount > 0)<span class="badge-dot">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>@endif
                </button>
                <div class="dropdown-menu dropdown-menu-end" style="width: 360px; max-width: 92vw">
                    <div class="d-flex align-items-center justify-content-between px-2 pt-1 pb-2">
                        <div class="dropdown-header m-0">Notifications</div>
                        <form method="POST" action="{{ route('notifications.read-all') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-soft-primary">Mark all read</button>
                        </form>
                    </div>
                    <div style="max-height: 330px; overflow-y:auto">
                        @forelse($topNotifications as $n)
                            <a class="d-flex align-items-start gap-2 notif-item {{ $n->read_at ? '' : 'notif-unread' }}"
                               href="{{ $n->url ? url($n->url) : route('notifications.index') }}">
                                <span class="ni-ic {{ match($n->type){'danger'=>'text-bg-danger','warning'=>'text-bg-warning','success'=>'text-bg-success',default=>'text-bg-primary'} }}"><i class="bi {{ match($n->type){'danger'=>'bi-exclamation-triangle','warning'=>'bi-exclamation-circle','success'=>'bi-check-circle',default=>'bi-info-circle'} }}"></i></span>
                                <span>
                                    <span class="ni-t d-block">{{ $n->title }}</span>
                                    <span class="ni-b d-block">{{ \Illuminate\Support\Str::limit($n->body ?? '', 90) }}</span>
                                    <span class="ni-time d-block">{{ $n->created_at->diffForHumans() }}</span>
                                </span>
                            </a>
                        @empty
                            <div class="text-center py-5 text-soft">
                                <i class="bi bi-bell-slash d-block mb-2" style="font-size:1.6rem"></i>
                                No notifications yet
                            </div>
                        @endforelse
                    </div>
                    <div class="text-center pt-2 border-top mt-1">
                        <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-link fw-semibold">View all notifications</a>
                    </div>
                </div>
            </div>

            {{-- Profile --}}
            <div class="dropdown">
                <button class="profile-trigger dropdown-toggle" data-bs-toggle="dropdown" style="border:none">
                    @if($admin->photo_url)
                        <img src="{{ $admin->photo_url }}" class="person-avatar" style="width:36px;height:36px;border-radius:10px" alt="">
                    @else
                        <span class="person-avatar" style="width:36px;height:36px;border-radius:10px;font-size:.8rem">{{ \App\Support\Avatar::initials($admin->name) }}</span>
                    @endif
                    <span class="meta text-start">
                        <span class="nm d-block">{{ $admin->name }}</span>
                        <span class="em d-block">Administrator</span>
                    </span>
                </button>
                <div class="dropdown-menu dropdown-menu-end" style="width: 240px">
                    <div class="px-2 py-2 text-center border-bottom mb-1">
                        <span class="badge text-bg-primary">Admin Account</span>
                    </div>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>My Profile</a>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}#password"><i class="bi bi-shield-lock me-2"></i>Change Password</a>
                    <a class="dropdown-item" href="{{ route('settings.index') }}"><i class="bi bi-gear me-2"></i>Settings</a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
