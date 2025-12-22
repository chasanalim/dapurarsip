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
                    ['label' => 'Statistik Pengunjung', 'route' => route('dashboard.guest-book')],
                ]" />

                <x-admin.sidebar-link-caption label="Survei" />

                <x-admin.sidebar-link :label="'Survei'" :icon="'ti ti-message'" :route="''" :childs="[
                    ['label' => 'Daftar', 'route' => route('survey.index')],
                    ['label' => 'Form', 'route' => route('survey.forms.index')],
                    ['label' => 'Isi Survei', 'route' => route('survey.responses.index')],
                ]" />
                
            </ul>
        </div>
    </div>
</nav>
