<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', 'Guest Processing Dashboard')
    </title>
    <!-- Preload local fonts to prevent text reflow/jumping on navigation -->
    <link rel="preload" href="{{ asset('fonts/Inter-4.1/web/InterVariable.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/Plus_Jakarta_Sans/PlusJakartaSans-VariableFont_wght.ttf') }}" as="font" type="font/ttf" crossorigin>
    <!-- Include local Bootstrap CSS -->
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Sidebar CSS (loaded in head to prevent FOUC/jumping on navigation) -->
    <link href="{{ asset('css/sidebar.css') }}" rel="stylesheet">
    <!-- Component-Specific Border Radius Design System -->
    <link href="{{ asset('css/global-radius.css') }}" rel="stylesheet">
    <!-- Receptionist Modal Custom Theme -->
    <link href="{{ asset('css/receptionist-modal-theme.css') }}" rel="stylesheet">
    <!-- Staggered Section Entrance Animation -->
    <link href="{{ asset('css/section-entrance.css') }}" rel="stylesheet">
    <script>
        (function () {
            try {
                var role = 'receptionist';
                var section = 'receptionist:' + (window.location.pathname || '');
                var loginTriggered = @json((bool) session('trigger_section_entrance'));
                if (loginTriggered) {
                    sessionStorage.removeItem('hotel_countup_done_' + role);
                }
                if (window.location.pathname.indexOf('/dashboardreceptionist') === 0 || window.location.pathname === '/dashboard') {
                    var doneRaw = sessionStorage.getItem('hotel_countup_done_' + role);
                    var doneMap = doneRaw ? JSON.parse(doneRaw) : {};
                    if (!doneMap['receptionist:overview']) {
                        document.documentElement.classList.add('countup-pending');
                    }
                }
                var pending = sessionStorage.getItem('hotel_section_entrance_pending_' + role) === '1';
                var last = sessionStorage.getItem('hotel_section_last_' + role);
                var shouldAnimate = loginTriggered || pending || last !== section;
                window.__hotelSectionEntrance = { role: role, section: section, shouldAnimate: shouldAnimate };
                if (shouldAnimate) {
                    document.documentElement.classList.add('stagger-entrance-pending');
                }
            } catch (e) {}
        })();
    </script>
</head>
