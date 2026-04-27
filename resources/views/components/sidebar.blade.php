<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    @php
        $siteLogo = \App\Models\Setting::where('key', 'site_logo')->value('value') ?? 'assets/images/logo-dark.png';
    @endphp
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="index.html" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset("public/" . $siteLogo) }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ asset("public/" . $siteLogo) }}" alt="" style="    width: 200px;
    height: 55px;">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index.html" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset("public/" . $siteLogo) }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ asset("public/" . $siteLogo) }}" alt="" style="    width: 200px;
    height: 55px;">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div class="dropdown sidebar-user m-1 rounded">
        <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <span class="d-flex align-items-center gap-2">
                <div
                    class="header-profile-user d-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded fw-bold fs-16">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <span class="text-start">
                    <span class="d-block fw-medium sidebar-user-name-text">{{ auth()->user()->name }}</span>
                    <span class="d-block fs-14 sidebar-user-name-sub-text"><i
                            class="ri ri-circle-fill fs-10 text-success align-baseline"></i> <span
                            class="align-middle">Online</span></span>
                </span>
            </span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <!-- item-->
            <h6 class="dropdown-header">Welcome {{ explode(' ', trim(auth()->user()->name))[0] }}!</h6>
            <a class="dropdown-item" href="pages-profile.html"><i
                    class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                    class="align-middle">Profile</span></a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="dropdown-item" href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span class="align-middle"
                        data-key="t-logout">Logout</span>
                </a>
            </form>
        </div>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>

                <!-- Always visible -->
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('dashboard') }}">
                        <i class="ri-dashboard-2-line"></i>
                        <span data-key="t-dashboards">Dashboard</span>
                    </a>
                </li>

                @if(!in_array(auth()->user()->role, ['dentist', 'hygienist']))
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('tasks.index') }}">
                        <i class="ri-check-double-line"></i>
                        <span data-key="t-apps">Daily Tasks</span>
                    </a>
                </li>
                @endif

                {{-- Incidents visible to ALL roles EXCEPT Dentist/Hygienist per latest request --}}
                @if(!in_array(auth()->user()->role, ['dentist', 'hygienist']))
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('incidents.index') }}">
                        <i class="ri-alarm-warning-line"></i>
                        <span data-key="t-incidents">Incidents &amp; Issues</span>
                    </a>
                </li>
                @endif

                {{-- Rota visible to ALL roles (receptionists get read-only view) --}}
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('rota.index') }}">
                        <i class="ri-calendar-todo-line"></i>
                        <span data-key="t-rota">Staff Rota</span>
                    </a>
                </li>

                <!-- Hide everything else from receptionist and viewer -->
                @if(!in_array(auth()->user()->role, ['receptionist', 'viewer']))

                    @if(in_array(auth()->user()->role, ['manager', 'admin']))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ route('tasks.history') }}">
                                <i class="ri-file-history-line"></i>
                                <span data-key="t-history">Task Audit History</span>
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link menu-link" href="{{ route('stock.index') }}">
                            <i class="ri-archive-line"></i>
                            <span data-key="t-pages">Stock Management</span>
                        </a>
                    </li>

                    @if(in_array(auth()->user()->role, ['manager', 'admin']))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ route('stock.history') }}">
                                <i class="ri-history-line"></i>
                                <span data-key="t-stock-history">Stock Audit Logs</span>
                            </a>
                        </li>
                    @endif



                    @if(in_array(auth()->user()->role, ['manager', 'admin']))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ route('surgeries.index') }}">
                                <i class="ri-hospital-line"></i>
                                <span data-key="t-surgeries">Surgeries</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ route('staff.index') }}">
                                <i class="ri-team-line"></i>
                                <span data-key="t-staff">Manage Staff</span>
                            </a>
                        </li>
                    @endif

                @endif
            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->