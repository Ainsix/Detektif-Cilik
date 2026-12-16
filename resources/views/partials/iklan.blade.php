@if (config('iklan.aktif'))
    <aside class="ik">
        <a href="{{ config('iklan.link') }}" target="_blank" rel="noopener sponsored" class="ik-link">
            <span class="ik-label">IKLAN</span>

            @if (config('iklan.banner_desktop'))
                <picture>
                    @if (config('iklan.banner_mobile'))
                        <source media="(max-width: 640px)" srcset="{{ asset(config('iklan.banner_mobile')) }}">
                    @endif
                    <img src="{{ asset(config('iklan.banner_desktop')) }}"
                         alt="{{ config('iklan.nama') }}" class="ik-img">
                </picture>
            @else
                <span class="ik-card">
                    <strong>{{ config('iklan.nama') }}</strong>
                    <span>{{ config('iklan.teks') }}</span>
                </span>
            @endif
        </a>
    </aside>
@endif