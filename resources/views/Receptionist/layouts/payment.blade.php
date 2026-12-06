<!DOCTYPE html>
<html lang="en">
    <!-- Head -->
    @include('Receptionist.partials.head')
    <!-- End of Head -->
    <body class="m-0 p-0 overflow-hidden" style="background-color: #FAF8F5; font-family: 'Inter', system-ui, -apple-system, sans-serif; height: 100vh;">
        <div class="container-fluid p-0 vh-100 overflow-hidden" style="background-color: #FAF8F5;">
            <div class="row g-0 flex-nowrap h-100 w-100 m-0">
                <!-- Sidebar -->
                @include('Receptionist.partials.sidebar')
                <!-- End of sidebar -->

                <!-- Main Content Area -->
                <div class="col d-flex flex-column h-100 overflow-hidden" id="content" style="min-width: 0; background-color: #FAF8F5;">
                    <!-- Topbar -->
                    @include('Receptionist.partials.topbar')
                    <!-- End of Topbar -->

                    <!-- Page Content -->
                    <main class="p-3 p-xl-4 flex-grow-1 overflow-y-auto overflow-x-hidden receptionist-main-content" style="background-color: #f8f9fa;">
                        @yield('billing-content')
                    </main>
                    <!-- End of Page Content -->
                </div>
                <!-- End of Main Content Area -->
            </div>
        </div>

        <!-- Notification Overlay -->
        @include('Receptionist.partials.notifications')

        <!-- Scripts -->
        @include('Receptionist.partials.scripts')
        @stack('scripts')
        <!-- End of Scripts -->
    </body>
</html>
