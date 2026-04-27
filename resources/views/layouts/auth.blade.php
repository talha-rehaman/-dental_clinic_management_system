<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable" data-theme="default" data-theme-colors="default">
<head>
    <x-header-links />
</head>
<body>
    <div class="auth-page-wrapper">
        <!-- auth page content -->
        <div class="auth-page-content">
            <div class="container">
                @yield('content')
            </div>
            <!-- end container -->
        </div>
        <!-- end auth page content -->
    </div>
    <x-footer-links />
</body>
</html>
