<!-- Falling Snow Canvas (delta-time 60/120fps) -->
<canvas id="snowCanvas" class="snow-canvas" aria-hidden="true"></canvas>

<!-- Subtle Floating Festive Decorative Elements -->
<div id="floatingElements" class="floating-elements" aria-hidden="true">
    <!-- Top-left 8-point sparkle star -->
    <svg class="float-ornament float-pos-1" viewBox="0 0 40 40" width="32" height="32">
        <path d="M20 2 L22.8 15.2 L36 18 L22.8 20.8 L20 34 L17.2 20.8 L4 18 L17.2 15.2 Z" fill="#FFFFFF" opacity="0.72"/>
    </svg>

    <!-- Mid-right snowflake -->
    <svg class="float-ornament float-pos-2" viewBox="0 0 48 48" width="38" height="38">
        <g stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" fill="none" opacity="0.55">
            <line x1="24" y1="4" x2="24" y2="44"/>
            <line x1="6.7" y1="14" x2="41.3" y2="34"/>
            <line x1="41.3" y1="14" x2="6.7" y2="34"/>
            <polyline points="19,9 24,14 29,9"/>
            <polyline points="19,39 24,34 29,39"/>
            <polyline points="11,21 15,18 13,13"/>
            <polyline points="35,35 33,30 37,27"/>
        </g>
    </svg>

    <!-- Lower-left holly cluster (Green leaves + Red berries) -->
    <svg class="float-ornament float-pos-3" viewBox="0 0 60 44" width="44" height="34">
        <path d="M28 24 C18 10, 8 14, 6 24 C14 26, 20 30, 28 24 Z" fill="#0F6B35" stroke="#FFFFFF" stroke-width="0.9" opacity="0.78"/>
        <path d="M30 24 C40 8, 50 14, 54 24 C45 27, 38 30, 30 24 Z" fill="#198F49" stroke="#FFFFFF" stroke-width="0.9" opacity="0.78"/>
        <circle cx="29" cy="24" r="4" fill="#C8102E"/>
        <circle cx="25" cy="29" r="3.4" fill="#E61938"/>
        <circle cx="33" cy="29" r="3.4" fill="#C8102E"/>
    </svg>

    <!-- Mid-left tiny star -->
    <svg class="float-ornament float-pos-4" viewBox="0 0 32 32" width="24" height="24">
        <polygon points="16,2 19,12 29,12 21,18 24,28 16,22 8,28 11,18 3,12 13,12" fill="#FFFFFF" opacity="0.5"/>
    </svg>

    <!-- Lower-right festive star & red berry glow -->
    <svg class="float-ornament float-pos-5" viewBox="0 0 40 40" width="30" height="30">
        <path d="M20 4 L22.5 16.5 L35 19 L22.5 21.5 L20 34 L17.5 21.5 L5 19 L17.5 16.5 Z" fill="#C8102E" opacity="0.65"/>
        <circle cx="20" cy="19" r="3" fill="#FFFFFF"/>
    </svg>
</div>
