@props([
    'size' => 'md',
    'showSubtitle' => true,
    'showWordmark' => true,
    'onlyIcon' => false,
    'monochrome' => false,
])

@php
    $id = 'sg_logo_' . substr(md5(uniqid(mt_rand(), true)), 0, 8);
    
    $dimensions = match($size) {
        'sm' => ['w' => 32, 'h' => 32, 'title' => '0.98rem', 'sub' => '0.58rem', 'gap' => '0.55rem'],
        'lg' => ['w' => 52, 'h' => 52, 'title' => '1.55rem', 'sub' => '0.74rem', 'gap' => '0.85rem'],
        default => ['w' => 40, 'h' => 40, 'title' => '1.2rem', 'sub' => '0.65rem', 'gap' => '0.65rem'],
    };

    $isOnlyIcon = $onlyIcon || !$showWordmark;
@endphp

<div {{ $attributes->merge(['class' => 'd-inline-flex align-items-center text-decoration-none']) }} style="gap: {{ $dimensions['gap'] }};">
    <!-- SVG Emblem -->
    <svg width="{{ $dimensions['w'] }}" height="{{ $dimensions['h'] }}" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0" style="display: block;">
        <defs>
            @if(!$monochrome)
                <linearGradient id="border_{{ $id }}" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#6366F1"/>
                    <stop offset="100%" stop-color="#06B6D4"/>
                </linearGradient>
                <linearGradient id="barrier_{{ $id }}" x1="0%" y1="100%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#06B6D4"/>
                    <stop offset="50%" stop-color="#38BDF8"/>
                    <stop offset="100%" stop-color="#818CF8"/>
                </linearGradient>
                <radialGradient id="bg_{{ $id }}" cx="30%" cy="25%" r="85%">
                    <stop offset="0%" stop-color="#1E293B"/>
                    <stop offset="100%" stop-color="#0F172A"/>
                </radialGradient>
                <filter id="glow_{{ $id }}" x="-20%" y="-20%" width="140%" height="140%">
                    <feGaussianBlur stdDeviation="1" result="blur"/>
                    <feComposite in="SourceGraphic" in2="blur" operator="over"/>
                </filter>
            @endif
        </defs>

        @if($monochrome)
            <!-- Monochrome Print Emblem -->
            <rect x="2" y="2" width="44" height="44" rx="11" fill="#FFFFFF" stroke="#0F172A" stroke-width="2"/>
            <!-- 2 QR Matrix Nodes -->
            <rect x="31" y="9.5" width="4" height="4" rx="1" fill="#0F172A"/>
            <rect x="37" y="9.5" width="4" height="4" rx="1" fill="#0F172A"/>
            <!-- Portal Gate & S-G Silhouette -->
            <path d="M 13 18 C 13 15 15 13.5 18 13.5 L 26 13.5" stroke="#0F172A" stroke-width="2.6" stroke-linecap="round"/>
            <path d="M 13 18 L 13 34" stroke="#0F172A" stroke-width="2.6" stroke-linecap="round"/>
            <path d="M 24 17.5 L 17 17.5 C 14.5 17.5 13.5 19 13.5 21 C 13.5 23.5 15.5 24.5 19 25 L 23 25.5 C 26.5 26 28 27.5 28 30 C 28 32.5 26 34 22.5 34 L 14 34" stroke="#0F172A" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M 28 26.5 L 35 26.5 L 35 32 C 35 33.5 33.5 34.5 31.5 34.5 L 27.5 34.5" stroke="#0F172A" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
            <!-- Diagonal Barrier Arm -->
            <line x1="10" y1="31" x2="36" y2="17" stroke="#0F172A" stroke-width="2.8" stroke-linecap="round"/>
            <circle cx="10.5" cy="30.5" r="2" fill="#FFFFFF" stroke="#0F172A" stroke-width="1.8"/>
        @else
            <!-- Dark-Tech Squircle (#0F172A) with Gradient Border (#6366F1 to #06B6D4) -->
            <rect x="2" y="2" width="44" height="44" rx="11" fill="url(#bg_{{ $id }})"/>
            <rect x="2" y="2" width="44" height="44" rx="11" fill="none" stroke="url(#border_{{ $id }})" stroke-width="1.6"/>

            <!-- 2 QR Matrix Nodes at Top Right -->
            <rect x="31" y="9.5" width="3.8" height="3.8" rx="0.9" fill="#06B6D4"/>
            <rect x="36.5" y="9.5" width="3.8" height="3.8" rx="0.9" fill="#6366F1"/>
            <rect x="37.5" y="15" width="2" height="2" rx="0.5" fill="#38BDF8" opacity="0.6"/>

            <!-- Portal Gate Pillars -->
            <path d="M 13 18 C 13 15 15 13.5 18 13.5 L 26 13.5" stroke="#94A3B8" stroke-width="2.2" stroke-linecap="round" opacity="0.75"/>
            <path d="M 13 18 L 13 34" stroke="#64748B" stroke-width="2.2" stroke-linecap="round" opacity="0.8"/>

            <!-- Geometric Abstract S-G Monogram -->
            <path d="M 24 17.5 L 17 17.5 C 14.5 17.5 13.5 19 13.5 21 C 13.5 23.5 15.5 24.5 19 25 L 23 25.5 C 26.5 26 28 27.5 28 30 C 28 32.5 26 34 22.5 34 L 14 34" 
                  stroke="url(#border_{{ $id }})" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M 28 26.5 L 35 26.5 L 35 32 C 35 33.5 33.5 34.5 31.5 34.5 L 27.5 34.5" 
                  stroke="#38BDF8" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>

            <!-- Glowing Diagonal Barrier Arm (Palang Gerbang Cyan-Indigo) -->
            <line x1="10" y1="31" x2="36" y2="17" stroke="#06B6D4" stroke-width="4.5" stroke-linecap="round" opacity="0.35" filter="url(#glow_{{ $id }})"/>
            <line x1="10" y1="31" x2="36" y2="17" stroke="url(#barrier_{{ $id }})" stroke-width="2.6" stroke-linecap="round"/>
            <circle cx="10.5" cy="30.5" r="2.2" fill="#0F172A" stroke="#06B6D4" stroke-width="1.6"/>
        @endif
    </svg>

    <!-- Wordmark -->
    @if(!$isOnlyIcon)
        <div class="d-flex flex-column justify-content-center" style="line-height: 1.15; min-width: 0;">
            <div class="fw-extrabold tracking-tight" style="font-size: {{ $dimensions['title'] }}; font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; white-space: nowrap;">
                @if($monochrome)
                    <span style="color: #0F172A; font-weight: 800;">SIBER-GATE</span>
                @else
                    <span style="color: #F8FAFC; font-weight: 800;">SIBER</span><span style="background: linear-gradient(135deg, #6366F1 0%, #06B6D4 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800;">-GATE</span>
                @endif
            </div>
            @if($showSubtitle)
                <small class="fw-bold text-uppercase" style="font-size: {{ $dimensions['sub'] }}; letter-spacing: 0.12em; color: {{ $monochrome ? '#475569' : '#38BDF8' }}; line-height: 1; margin-top: 2px; white-space: nowrap;">
                    UINSSC SMART GATEWAY
                </small>
            @endif
        </div>
    @endif
</div>
