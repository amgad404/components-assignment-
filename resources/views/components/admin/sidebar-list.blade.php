@props(['link', 'list_name'])

<li class="menu-item active">
    <a href="{{ route($link) }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div data-i18n="Analytics">{{ $list_name }}</div>
    </a>
</li>