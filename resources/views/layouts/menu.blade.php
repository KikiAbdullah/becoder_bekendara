<!-- Main navbar -->
<aside id="layout-menu" class="layout-menu-horizontal menu-horizontal menu bg-menu-theme flex-grow-0">
    <div class="container-xxl d-flex h-100">
        <ul class="menu-inner">
            <!-- Dashboards -->
            <li class="menu-item {{ $title == 'Dashboard' ? 'active' : '' }}">
                <a href="{{ route('siteurl') }}" class="menu-link">
                    <i class="menu-icon tf-icons ri-home-smile-line"></i>
                    <div data-i18n="Dashboards">Dashboards</div>
                </a>
            </li>

            {{-- ========================================
                 OPERASIONAL FLEETORA
            ======================================== --}}
            <li class="menu-header mt-5">
                <span class="menu-header-text" data-i18n="Operasional">Operasional</span>
            </li>

            <!-- Armada -->
            <li class="menu-item {{ $title == 'Armada' ? 'active' : '' }}">
                <a href="{{ route('armada.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ri-car-line"></i>
                    <div data-i18n="Armada">Armada</div>
                </a>
            </li>

            <!-- Pelanggan -->
            <li class="menu-item {{ $title == 'Pelanggan' ? 'active' : '' }}">
                <a href="{{ route('pelanggan.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ri-user-heart-line"></i>
                    <div data-i18n="Pelanggan">Pelanggan</div>
                </a>
            </li>

            <!-- Transaksi Sewa -->
            <li class="menu-item {{ in_array($title, ['Sewa', 'Sewa Baru', 'Daftar Sewa']) ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ri-exchange-funds-line"></i>
                    <div data-i18n="Transaksi">Transaksi</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ $title == 'Sewa Baru' ? 'active' : '' }}">
                        <a href="{{ route('booking.create') }}" class="menu-link">
                            <div data-i18n="Sewa Baru">Sewa Baru</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $title == 'Daftar Sewa' ? 'active' : '' }}">
                        <a href="{{ route('booking.index') }}" class="menu-link">
                            <div data-i18n="Daftar Sewa">Daftar Sewa</div>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Maintenance -->
            <li class="menu-item {{ $title == 'Maintenance' ? 'active' : '' }}">
                <a href="{{ route('maintenance.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ri-tools-line"></i>
                    <div data-i18n="Maintenance">Maintenance</div>
                </a>
            </li>

            {{-- ========================================
                 LAPORAN
            ======================================== --}}
            <li class="menu-header mt-5">
                <span class="menu-header-text" data-i18n="Laporan">Laporan</span>
            </li>

            <li class="menu-item {{ str_contains(request()->route()->getName(), 'report.') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ri-file-chart-line"></i>
                    <div data-i18n="Laporan">Laporan</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ request()->routeIs('report.finance') ? 'active' : '' }}">
                        <a href="{{ route('report.finance') }}" class="menu-link">
                            <div data-i18n="Keuangan">Keuangan</div>
                        </a>
                    </li>
                    <li class="menu-item {{ request()->routeIs('report.vehicle') ? 'active' : '' }}">
                        <a href="{{ route('report.vehicle') }}" class="menu-link">
                            <div data-i18n="Kendaraan">Kendaraan</div>
                        </a>
                    </li>
                    <li class="menu-item {{ request()->routeIs('report.maintenance') ? 'active' : '' }}">
                        <a href="{{ route('report.maintenance') }}" class="menu-link">
                            <div data-i18n="Maintenance">Maintenance</div>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Settings -->
            <li class="menu-item {{ request()->routeIs('settings.index') ? 'active' : '' }}">
                <a href="{{ route('settings.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ri-settings-5-line"></i>
                    <div data-i18n="Pengaturan">Pengaturan</div>
                </a>
            </li>

            {{-- ========================================
                 SETUP
            ======================================== --}}
            @canany(['permissions_view', 'roles_view', 'users_view', 'debug_view'])
                <li class="menu-header mt-5">
                    <span class="menu-header-text" data-i18n="Setup">Setup</span>
                </li>
                <li class="menu-item {{ in_array($title, ['Permission', 'Role', 'User']) ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons ri-settings-3-line"></i>
                        <div data-i18n="Setup">Setup</div>
                    </a>
                    <ul class="menu-sub">
                        @can('permissions_view')
                            <li class="menu-item {{ $title == 'Permission' ? 'active' : '' }}">
                                <a href="{{ route('user-setup.permission.index') }}" class="menu-link">
                                    <i class="menu-icon tf-icons ri-key-line"></i>
                                    <div data-i18n="Permission">Permission</div>
                                </a>
                            </li>
                        @endcan
                        @can('roles_view')
                            <li class="menu-item {{ $title == 'Role' ? 'active' : '' }}">
                                <a href="{{ route('user-setup.role.index') }}" class="menu-link">
                                    <i class="menu-icon tf-icons ri-user-settings-line"></i>
                                    <div data-i18n="Role">Role</div>
                                </a>
                            </li>
                        @endcan
                        @can('users_view')
                            <li class="menu-item {{ $title == 'User' ? 'active' : '' }}">
                                <a href="{{ route('user-setup.user.index') }}" class="menu-link">
                                    <i class="menu-icon tf-icons ri-user-line"></i>
                                    <div data-i18n="User">User</div>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            {{-- ========================================
                 DEBUG / LOG VIEWER
            ======================================== --}}
            @can('debug_view')
                <li class="menu-item {{ $title == 'Log Viewer' ? 'active' : '' }}">
                    <a href="{{ route('debug.log-viewer.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ri-error-warning-line text-danger"></i>
                        <div data-i18n="Log Viewer">Log Viewer</div>
                    </a>
                </li>
            @endcan

        </ul>
    </div>
</aside>
<!-- /main navbar -->
