@props(['label', 'icon' => false, 'route' => 'javascript:void(0);', 'childs' => false])

<li class="pc-item {{ !$childs ?: 'pc-hasmenu' }}">
    <a href="{{ !$childs ? $route : 'javascript:void(0);' }}" class="pc-link">
        @if ($icon)<span class="pc-micon"><i class="{{ $icon }}"></i></span>@endif
        <span class="pc-mtext">{{ $label }}</span>
        @if ($childs)<span class="pc-arrow"><i data-feather="chevron-right"></i></span>@endif
    </a>
    @if ($childs)
    <ul class="pc-submenu">
        @foreach ($childs as $child)
        <x-admin.sidebar-link :label="$child['label']" :icon="$child['icon'] ?? 'ti ti-circle'" :route="$child['route']"
            :childs="$child['childs'] ?? []" />
        @endforeach
    </ul>
    @endif
</li>