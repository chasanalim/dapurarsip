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

                <x-admin.sidebar-link :label="'Dashboard'" :icon="'ti ti-dashboard'" :route="'#'" :childs="[
                    ['label' => 'Katalog Akuisisi', 'route' => route('dashboard.catalogs-acquisition'), 'childs' => false],
                ]" />

                <x-admin.sidebar-link :label="'Dashboard 2'" :icon="'ti ti-dashboard'" :route="route('dashboard2')" />

                <x-admin.sidebar-link-caption label="Laporan" />

                <x-admin.sidebar-link :label="'Katalog'" :icon="'ti ti-archive'" :route="'#'" :childs="[
                    ['label' => 'Laporan Katalog Per Kriteria', 'icon' => 'ti ti-file-plus', 'route' => '#', 'childs' => false],

                ]" />

                <x-admin.sidebar-link :label="'Koleksi'" :icon="'ti ti-archive'" :route="'#'" :childs="[
                    ['label' => 'Laporan Buku Induk', 'icon' => 'ti ti-file-plus', 'route' => '#', 'childs' => false],
                    ['label' => 'Laporan Koleksi Per Periodik', 'icon' => 'ti ti-file-text', 'route' => '#', 'childs' => false],
                ]" />

                <x-admin.sidebar-link-caption label="Impot Data" />

                <x-admin.sidebar-link :label="'Data Catalog'" :icon="'ti ti-archive'" :route="'#'"
                    :childs="[
                    ['label' => 'import CSV', 'icon' => 'ti ti-file-plus', 'route' => '#', 'childs' => false],
                ]" />
                <x-admin.sidebar-link :label="'Data Koleksi'" :icon="'ti ti-archive'" :route="'#'"
                    :childs="[
                    ['label' => 'import CSV', 'icon' => 'ti ti-file-plus', 'route' => '#', 'childs' => false],
                ]" />
            </ul>
        </div>
    </div>
</nav>