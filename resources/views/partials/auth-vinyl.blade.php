{{--
    Ilustración musical original en SVG: vinilo, auriculares, notas y ecualizador.
    Es decorativa: se usa con aria-hidden="true".

    Se usa desde dos sitios (el panel lateral y la portada en móvil), así que
    los ids de los gradientes llevan un sufijo para que no se repitan en una
    misma página. Se pasa con: @include('partials.auth-vinyl', ['sufijo' => 'x'])
--}}
@php($sufijo = $sufijo ?? 'panel')

<svg viewBox="40 40 340 350" role="presentation" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="vinylGrad-{{ $sufijo }}" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#1b2b4a"/>
            <stop offset="100%" stop-color="#0a1120"/>
        </linearGradient>
        <linearGradient id="labelGrad-{{ $sufijo }}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#3d8bfd"/>
            <stop offset="100%" stop-color="#007bff"/>
        </linearGradient>
        <linearGradient id="cupGrad-{{ $sufijo }}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#ffd75e"/>
            <stop offset="100%" stop-color="#f0a900"/>
        </linearGradient>
    </defs>

    <!-- Halo suave detrás del vinilo -->
    <circle cx="210" cy="185" r="145" fill="rgba(61, 139, 253, .10)"/>

    <!-- Vinilo (gira con CSS) -->
    <g class="ill-vinyl">
        <circle cx="210" cy="185" r="128" fill="url(#vinylGrad-{{ $sufijo }})"/>
        <circle cx="210" cy="185" r="128" fill="none" stroke="rgba(255, 255, 255, .10)" stroke-width="1"/>
        <circle cx="210" cy="185" r="112" fill="none" stroke="rgba(255, 255, 255, .07)" stroke-width="1.5"/>
        <circle cx="210" cy="185" r="96" fill="none" stroke="rgba(255, 255, 255, .06)" stroke-width="1.5"/>
        <circle cx="210" cy="185" r="80" fill="none" stroke="rgba(255, 255, 255, .05)" stroke-width="1.5"/>
        <circle cx="210" cy="185" r="64" fill="none" stroke="rgba(255, 255, 255, .05)" stroke-width="1.5"/>
        <circle cx="210" cy="185" r="40" fill="url(#labelGrad-{{ $sufijo }})"/>
        <circle cx="210" cy="185" r="40" fill="none" stroke="rgba(0, 0, 0, .25)" stroke-width="2"/>
        <circle cx="210" cy="185" r="6" fill="#0a1120"/>
    </g>

    <!-- Auriculares apoyados sobre el vinilo -->
    <g class="ill-headphones">
        <path d="M78 190a132 132 0 0 1 264 0" fill="none" stroke="url(#cupGrad-{{ $sufijo }})" stroke-width="13" stroke-linecap="round"/>
        <rect x="62" y="176" width="30" height="72" rx="15" fill="url(#cupGrad-{{ $sufijo }})"/>
        <rect x="70" y="188" width="14" height="48" rx="7" fill="rgba(11, 18, 32, .35)"/>
        <rect x="328" y="176" width="30" height="72" rx="15" fill="url(#cupGrad-{{ $sufijo }})"/>
        <rect x="336" y="188" width="14" height="48" rx="7" fill="rgba(11, 18, 32, .35)"/>
    </g>

    <!-- Notas musicales flotando -->
    <g class="ill-note ill-note--a" fill="#e9ecef">
        <ellipse cx="328" cy="96" rx="11" ry="8" transform="rotate(-18 328 96)"/>
        <rect x="336" y="60" width="4" height="36" rx="2"/>
        <path d="M336 60q17 6 15 22" fill="none" stroke="#e9ecef" stroke-width="4" stroke-linecap="round"/>
    </g>
    <g class="ill-note ill-note--b" fill="#ffc107">
        <ellipse cx="90" cy="108" rx="11" ry="8" transform="rotate(-18 90 108)"/>
        <rect x="98" y="74" width="4" height="34" rx="2"/>
    </g>

    <!-- Ecualizador (barras que laten con CSS) -->
    <g class="ill-eq">
        <rect class="ill-eq-bar" x="150" y="318" width="11" height="52" rx="5" fill="#3d8bfd"/>
        <rect class="ill-eq-bar" x="171" y="318" width="11" height="52" rx="5" fill="#5ea3ff"/>
        <rect class="ill-eq-bar" x="192" y="318" width="11" height="52" rx="5" fill="#ffc107"/>
        <rect class="ill-eq-bar" x="213" y="318" width="11" height="52" rx="5" fill="#3d8bfd"/>
        <rect class="ill-eq-bar" x="234" y="318" width="11" height="52" rx="5" fill="#5ea3ff"/>
        <rect class="ill-eq-bar" x="255" y="318" width="11" height="52" rx="5" fill="#ffc107"/>
    </g>
</svg>
