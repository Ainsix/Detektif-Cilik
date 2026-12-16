@php($s = config('sponsor'))

@if (!empty($s['aktif']))
    <aside class="iklan-sponsor" aria-label="Iklan sponsor">
        <span class="iklan-label">IKLAN • SPONSOR</span>

        <a href="{{ $s['link'] }}" target="_blank" rel="sponsored noopener noreferrer" class="iklan-link">
            @if (!empty($s['banner_desktop']))
                <picture>
                    @if (!empty($s['banner_mobile']))
                        <source media="(max-width: 640px)" srcset="{{ asset($s['banner_mobile']) }}">
                    @endif
                    <img src="{{ asset($s['banner_desktop']) }}" alt="{{ $s['nama'] }}" loading="lazy">
                </picture>
            @else
                <div class="iklan-kartu">
                    <strong>{{ $s['nama'] }}</strong>
                    <span>{{ $s['teks'] }}</span>
                </div>
            @endif
        </a>
    </aside>

    <style>
        /* Ada di alur halaman biasa: tidak melayang, tidak menutupi permainan */
        .iklan-sponsor {
            position: static;
            max-width: 400px;
            margin: 16px auto;
            padding: 0 12px;
            box-sizing: border-box;
        }


        .iklan-label {
            display: block;
            font-size: 10px;
            letter-spacing: .08em;
            opacity: .6;
            margin-bottom: 4px;
        }

        .iklan-link {
            display: block;
            text-decoration: none;
            color: inherit;
        }

        .iklan-link img {
            display: block;
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }

        .iklan-link picture {
            display: block;
        }

        .iklan-kartu {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 14px 16px;
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 8px;
            background: rgba(255, 255, 255, .04);
        }

        .iklan-kartu strong {
            font-size: 15px;
        }

        .iklan-kartu span {
            font-size: 13px;
            opacity: .85;
        }

        @media (max-width: 640px) {
            .iklan-sponsor {
                margin: 12px auto;
            }

            .iklan-kartu {
                padding: 12px;
            }
        }
    </style>
@endif