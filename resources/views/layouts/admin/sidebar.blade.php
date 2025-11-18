<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ route('dashboard.index') }}"
                class="d-flex align-items-center gap-2 app-brand text-decoration-none">
                <img src="{{ asset('arpus.svg') }}" alt="logo" class="app-logo">
                <span class="app-brand-text">ARPUS SPACE</span>
            </a>

        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <x-admin.sidebar-link :label="'Dashboard'" :icon="'ti ti-dashboard'" :childs="[
                    ['label' => 'Katalog Akuisisi', 'route' => route('dashboard.catalogs-acquisition')],
                    ['label' => 'Katalog Sirkulasi', 'route' => route('dashboard.catalogs-sirculation')],
                ]" />

                <x-admin.sidebar-link-caption label="Survei" />

                <x-admin.sidebar-link :label="'Survei'" :icon="'ti ti-message'" :route="''" :childs="[
                    ['label' => 'Daftar', 'route' => '#'],
                    ['label' => 'Form', 'route' => route('survey.forms.index')],
                ]" />


                <x-admin.sidebar-link-caption label="Laporan" />

                <x-admin.sidebar-link :label="'Katalog'" :icon="'ti ti-archive'" :route="'#'" :childs="[
                    ['label' => 'Daftar', 'route' => '#'],
                    ['label' => 'Form', 'route' => route('survey.forms.index')],
                ]" />

                <x-admin.sidebar-link :label="'Koleksi'" :icon="'ti ti-archive'" :route="'#'" :childs="[
                    ['label' => 'Laporan Buku Induk', 'icon' => 'ti ti-file-plus', 'route' => '#', 'childs' => false],
                    [
                        'label' => 'Laporan Koleksi Per Periodik',
                        'icon' => 'ti ti-file-text',
                        'route' => '#',
                        'childs' => false,
                    ],
                ]" />

                <x-admin.sidebar-link-caption label="Impot Data" />

                <x-admin.sidebar-link :label="'Data Catalog'" :icon="'ti ti-archive'" :route="'#'" :childs="[['label' => 'import CSV', 'icon' => 'ti ti-file-plus', 'route' => '#', 'childs' => false]]" />
                <x-admin.sidebar-link :label="'Data Koleksi'" :icon="'ti ti-archive'" :route="'#'" :childs="[['label' => 'import CSV', 'icon' => 'ti ti-file-plus', 'route' => '#', 'childs' => false]]" />
            </ul>
        </div>
    </div>
</nav>
