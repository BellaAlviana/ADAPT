<div
    id="{{ $id ?? 'adapt-inline-orb' }}"
    class="orb-inline-card"
    role="status"
    aria-live="polite"
    hidden
>
    <div class="orb-inline-inner">
        <div
            class="orb-stage"
            role="button"
            tabindex="0"
            aria-label="Ikon AI ADAPt sedang memproses"
            title="Klik untuk memicu denyut orb"
        >
            <div class="orb-halo orb-halo-outer" aria-hidden="true"></div>
            <div class="orb-halo orb-halo-mid" aria-hidden="true"></div>
            <span class="orb-ripple" aria-hidden="true"></span>

            <div class="orb-orbit orb-orbit-a" aria-hidden="true">
                <span class="orb-particle orb-particle-lg"></span>
                <span class="orb-particle orb-particle-sm"></span>
            </div>
            <div class="orb-orbit orb-orbit-b" aria-hidden="true">
                <span class="orb-particle orb-particle-md"></span>
            </div>

            <div class="orb-core" aria-hidden="true">
                <svg class="orb-icon orb-icon-adapt" width="44" height="44" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path class="orb-sparkle-star" d="M16 10 Q17 18 25 19 Q17 20 16 28 Q15 20 7 19 Q15 18 16 10 Z"></path>
                    <circle class="orb-sparkle-ring" cx="25.5" cy="10.5" r="2.7"></circle>
                </svg>
                <svg class="orb-icon orb-icon-check" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
        </div>

        <h3 class="orb-title" data-orb-title>{{ $title ?? 'ADAPt sedang berpikir...' }}</h3>
        <p class="orb-desc" data-orb-desc>{{ $desc ?? 'Sedang menganalisis narasi dan menyusun Activity Diagram Anda.' }}</p>

        <div class="orb-dots" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</div>
