<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl" class="rtl" @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <!-- Google Tag Manager -->
        <script>
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
            new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer','GTM-PZBFJPZR');
        </script>
        <!-- End Google Tag Manager -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <script>
            function loadScript(a) {
                var b = document.getElementsByTagName("head")[0], c = document.createElement("script");
                c.type = "text/javascript";
                c.src = "https://tracker.metricool.com/resources/be.js";
                c.onreadystatechange = a;
                c.onload = a;
                b.appendChild(c);
            }
            loadScript(function () {
                beTracker.t({ hash: "cdd96c4a34522314394aa7b4d38db3d3" });
            });
        </script>
        <meta name="google-site-verification" content="4YgwNE5vkPYKck1JCCpo8sgmR7_F6SKHCNTQvz8wjgI" />

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" href="{{ asset('storage/images/logo-2.png') }}" type="image/png">

        {{-- Performance: discover critical dependencies early and avoid CSS @import waterfalls. --}}
        <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
        <link rel="dns-prefetch" href="//cdn.jsdelivr.net">

        <link rel="stylesheet" href="{{ asset('assets/css/vendors/bootstrap.rtl.min.css') }}">
        {{-- Icons are non-critical for first paint; load their stylesheet without blocking the initial render. --}}
        <link rel="preload" as="style" href="{{ asset('assets/css/vendors/uicons-regular-straight.css') }}" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="{{ asset('assets/css/vendors/uicons-regular-straight.css') }}"></noscript>
        <link rel="preload" as="style" href="{{ asset('assets/css/plugins/slick.css') }}" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="{{ asset('assets/css/plugins/slick.css') }}"></noscript>
        <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
        <link rel="preload" as="style" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css"></noscript>
        <link rel="stylesheet" href="{{ asset('assets/css/mohi.css') }}">

        @if (request()->path() === '/')
            <link rel="preload" as="image" href="{{ asset('assets/imgs/slider/slider-1.webp') }}" fetchpriority="high">
        @elseif (request()->is('website-templates'))
            <link rel="preload" as="image" href="{{ asset('assets/imgs/slider/slider-3.webp') }}" fetchpriority="high">
        @endif

        <style>
            /* Keep the initial loading overlay focused on its spinner only. */
            #initial-loader {
                position: fixed;
                inset: 0;
                z-index: 99999;
                display: grid;
                place-content: center;
                background: #fff;
                transition: opacity .2s ease;
            }
            #initial-loader .loader-spinner {
                width: 32px;
                height: 32px;
                margin: 0 auto;
                border: 3px solid #e5e7eb;
                border-top-color: #16a34a;
                border-radius: 50%;
                animation: initial-loader-spin .75s linear infinite;
            }
            @keyframes initial-loader-spin {
                to { transform: rotate(360deg); }
            }
            @media (prefers-reduced-motion: reduce) {
                #initial-loader .loader-spinner { animation-duration: 1.8s; }
            }
            /* Ensure regular-straight UI icons render consistently across Inertia pages. */
            i.fi-rs-check::before {
                font-family: uicons-regular-straight !important;
                font-style: normal;
                font-weight: normal !important;
                line-height: 1 !important;
            }
            .product-cart-wrap .product-img-action-wrap .product-img > a {
                aspect-ratio: auto;
            }
            .product-cart-wrap .product-img-action-wrap .product-img > a > img {
                height: auto;
                object-fit: contain;
            }
            /* Keep the second hero slide hidden until Slick initializes. */
            .hero-slider-1:not(.slick-initialized) .single-hero-slider:not(:first-child) {
                display: none !important;
            }
        </style>

        @routes
        @vite(['resources/js/app.ts'])
        @inertiaHead
    </head>
    <body>
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PZBFJPZR"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
        <div id="initial-loader" aria-hidden="true">
            <span class="loader-spinner"></span>
        </div>
        @inertia
    </body>
</html>