@props(['items'])
<li class="menu-item">
  <a href="javascript:void(0);" class="menu-link menu-toggle">
    <i class="menu-icon tf-icons bx bx-layout"></i>
    <div data-i18n="Layouts">Layouts</div>
  </a>

  <ul class="menu-sub">
    @foreach ($items as $item)
      <li class="menu-item">
        <a href="{{ route($item['link']) }}" class="menu-link">
          <div data-i18n="{{ $item['name'] }}">{{ $item['name'] }}</div>
        </a>
      </li>
    @endforeach
  </ul>
</li>
