<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ Auth::user()->is_admin ? route('dashboard.index') : route('survey.responses.index') }}"
                class="d-flex align-items-center gap-2 app-brand text-decoration-none">
                <img src="{{ asset('arpus.svg') }}" alt="logo" class="app-logo">
                <span class="app-brand-text">ARPUS SPACE</span>
            </a>

        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                @if (Auth::user()->is_admin)
                    {{-- Admin Menu --}}
                    <x-admin.sidebar-link :label="'Dashboard'" :icon="'ti ti-dashboard'" :childs="[
                        ['label' => 'Katalog Akuisisi', 'route' => route('dashboard.catalogs-acquisition')],
                        ['label' => 'Katalog Sirkulasi', 'route' => route('dashboard.catalogs-sirculation')],
                        ['label' => 'Statistik Pengunjung', 'route' => route('dashboard.guest-book')],
                    ]" />

                    <x-admin.sidebar-link-caption label="Manajemen" />

                    <x-admin.sidebar-link :label="'Survei'" :icon="'ti ti-clipboard-list'" :childs="[
                        ['label' => 'Daftar Survei', 'route' => route('survey.index')],
                        ['label' => 'Form Template', 'route' => route('survey.forms.index')],
                    ]" />
                @endif
                {{-- Non-Admin Menu (Library User) --}}
                <x-admin.sidebar-link-caption label="Survei" />

                <x-admin.sidebar-link :label="'Isi Survei'" :icon="'ti ti-pencil'" :route="route('survey.responses.index')" />

                <x-admin.sidebar-link-caption label="Manajemen Perpustakaan" />

                <x-admin.sidebar-link :label="'Daftar Perpustakaan'" :icon="'ti ti-building-bank'" :route="route('library.index')" />

            </ul>
        </div>
    </div>
</nav>
