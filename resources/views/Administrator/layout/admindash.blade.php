<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Alfrenzo's Hotel - Admin Dashboard</title>

    <!-- Preload local fonts to prevent text reflow/jumping on navigation -->
    <link rel="preload" href="{{ asset('fonts/Inter-4.1/web/InterVariable.woff2') }}" as="font" type="font/woff2"
        crossorigin>
    <link rel="preload" href="{{ asset('fonts/Plus_Jakarta_Sans/PlusJakartaSans-VariableFont_wght.ttf') }}"
        as="font" type="font/ttf" crossorigin>

    <!-- Bootstrap & Sidebar CSS -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sidebar.css') }}" rel="stylesheet">
    <!-- Component-Specific Border Radius Design System -->
    <link href="{{ asset('css/global-radius.css') }}" rel="stylesheet">
    <!-- Administrator Theme CSS -->
    <link href="{{ asset('css/Administrator/admin.css') }}" rel="stylesheet">
    <!-- Staggered Section Entrance Animation -->
    <link href="{{ asset('css/section-entrance.css') }}" rel="stylesheet">
    <script>
        (function() {
            try {
                var role = 'admin';
                var params = new URLSearchParams(window.location.search || '');
                var section = 'admin:' + (params.get('section') || 'overview');
                var loginTriggered = @json((bool) session('trigger_section_entrance'));
                if (loginTriggered) {
                    sessionStorage.removeItem('hotel_countup_done_' + role);
                }
                var secName = params.get('section') || 'overview';
                if (secName === 'overview' || secName === 'salerep' || secName === 'rooms') {
                    var doneRaw = sessionStorage.getItem('hotel_countup_done_' + role);
                    var doneMap = doneRaw ? JSON.parse(doneRaw) : {};
                    if (!doneMap[section]) {
                        document.documentElement.classList.add('countup-pending');
                    }
                }
                var pending = sessionStorage.getItem('hotel_section_entrance_pending_' + role) === '1';
                var last = sessionStorage.getItem('hotel_section_last_' + role);
                var shouldAnimate = loginTriggered || pending || last !== section;
                window.__hotelSectionEntrance = {
                    role: role,
                    section: section,
                    shouldAnimate: shouldAnimate
                };
                if (shouldAnimate) {
                    document.documentElement.classList.add('stagger-entrance-pending');
                }
            } catch (e) {}
        })();
    </script>
</head>

<body class="m-0 p-0 overflow-hidden admin-body"
    style="background-color: #FAF8F5; font-family: 'Inter', system-ui, -apple-system, sans-serif; height: 100vh; height: 100dvh;">

    @include('Administrator.partials.notifications')
    @include('Administrator.modals.deleteconfirm')

    <div class="container-fluid p-0 vh-100 overflow-hidden admin-shell" style="height: 100vh; height: 100dvh;">
        <div class="row g-0 flex-nowrap h-100 w-100 m-0">
            <!-- Sidebar -->
            @include('Administrator.partials.sidebar')

            <!-- Main Content Area -->
            <div class="col d-flex flex-column h-100 overflow-hidden" id="content" style="min-width: 0;">
                <!-- Topbar -->
                @include('Administrator.partials.topbar')

                <!-- Main Content Box -->
                <main class="p-2 p-sm-3 p-xl-4 flex-grow-1 overflow-y-auto overflow-x-hidden admin-main-content"
                    style="background-color: #FAF8F5;">
                    <div class="admin-content-container">
                        @php
                            $section = request('section', 'overview');
                        @endphp

                        @if ($section == 'overview')
                            @include('Administrator.content.overview')
                        @elseif($section == 'accman' || $section == 'staff')
                            @include('Administrator.content.accman')
                        @elseif($section == 'amenity')
                            @include('Administrator.content.amenity')
                        @elseif($section == 'activities')
                            @include('Administrator.content.activities')
                        @elseif($section == 'salerep')
                            @include('Administrator.content.salerep')
                        @elseif($section == 'rooms')
                            @include('Administrator.content.rooms')
                        @elseif($section == 'settings')
                            @include('Administrator.content.settings')
                        @else
                            @include('Administrator.content.overview')
                        @endif
                    </div>
                </main>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/section-entrance.js') }}"></script>
    <script src="{{ asset('js/count-up.js') }}"></script>

    <!-- Chart.js and Custom Scripts -->
    @include('Administrator.partials.scripts')
</body>

</html>
