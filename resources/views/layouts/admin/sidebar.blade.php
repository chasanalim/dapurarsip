<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ route('dashboard') }}" class="b-brand text-primary">
                <!-- ========   Change your logo from here   ============ -->
                <img src="{{ asset('assets/images/logo-dark.svg') }}" class="img-fluid logo-lg" alt="logo">
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item">
                    <a href="{{ route('dashboard') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                        <span class="pc-mtext">Dashboard</span>
                    </a>
                </li>

                <x-admin.sidebar-link-caption label="Manajemen Arsip" />

                <x-admin.sidebar-link :label="'Data Arsip'" :icon="'ti ti-archive'" :route="route('dashboard')"
                :childs="[
                    ['label' => 'Tambah Arsip', 'route' => route('dashboard')],
                    ['label' => 'Lihat Arsip', 'route' => route('dashboard'), 'childs' => [
                        ['label' => 'Semua Arsip', 'route' => route('dashboard')],
                        ['label' => 'Arsip Aktif', 'route' => route('dashboard')],
                        ['label' => 'Arsip Nonaktif', 'route' => route('dashboard')],
                    ]],
                ]"/>

                <x-admin.sidebar-link-caption label="Laporan" />


                <x-admin.sidebar-link :label="'Katalog'" :icon="'ti ti-archive'" :route="route('dashboard')"
                :childs="[
                    ['label' => 'Laporan Katalog Per Kriteria', 'icon' => 'ti ti-file-plus', 'route' => route('dashboard'), 'childs' => false],

                ]"/>

                <x-admin.sidebar-link :label="'Koleksi'" :icon="'ti ti-archive'" :route="route('dashboard')"
                :childs="[
                    ['label' => 'Laporan Buku Induk', 'icon' => 'ti ti-file-plus', 'route' => route('dashboard'), 'childs' => false],
                    ['label' => 'Laporan Koleksi Per Periodik', 'icon' => 'ti ti-file-text', 'route' => route('dashboard'), 'childs' => false],
                ]"/>

                <x-admin.sidebar-link-caption label="Impot Data" />

                <x-admin.sidebar-link :label="'Data Catalog'" :icon="'ti ti-archive'" :route="route('dashboard')"
                :childs="[
                    ['label' => 'import CSV', 'icon' => 'ti ti-file-plus', 'route' => route('dashboard'), 'childs' => false],
                ]"/>
                <x-admin.sidebar-link :label="'Data Koleksi'" :icon="'ti ti-archive'" :route="route('dashboard')"
                :childs="[
                    ['label' => 'import CSV', 'icon' => 'ti ti-file-plus', 'route' => route('dashboard'), 'childs' => false],
                ]"/>



                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-menu"></i></span>
                        <span class="pc-mtext">Menu levels</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        <li class="pc-item"><a class="pc-link" href="#!">Level 2.1</a></li>
                        <li class="pc-item pc-hasmenu">
                            <a href="#!" class="pc-link">
                                Level 2.2
                                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                            </a>
                            <ul class="pc-submenu">
                                <li class="pc-item"><a class="pc-link" href="#!">Level 3.1</a></li>
                                <li class="pc-item"><a class="pc-link" href="#!">Level 3.2</a></li>
                                <li class="pc-item pc-hasmenu">
                                    <a href="#!" class="pc-link">Level 3.3<span class="pc-arrow"><i
                                                data-feather="chevron-right"></i></span></a>
                                    <ul class="pc-submenu">
                                        <li class="pc-item"><a class="pc-link" href="#!">Level 4.1</a></li>
                                        <li class="pc-item"><a class="pc-link" href="#!">Level 4.2</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="pc-item pc-hasmenu">
                            <a href="#!" class="pc-link">Level 2.3<span class="pc-arrow"><i
                                        data-feather="chevron-right"></i></span></a>
                            <ul class="pc-submenu">
                                <li class="pc-item"><a class="pc-link" href="#!">Level 3.1</a></li>
                                <li class="pc-item"><a class="pc-link" href="#!">Level 3.2</a></li>
                                <li class="pc-item pc-hasmenu">
                                    <a href="#!" class="pc-link">Level 3.3<span class="pc-arrow"><i
                                                data-feather="chevron-right"></i></span></a>
                                    <ul class="pc-submenu">
                                        <li class="pc-item"><a class="pc-link" href="#!">Level 4.1</a></li>
                                        <li class="pc-item"><a class="pc-link" href="#!">Level 4.2</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
