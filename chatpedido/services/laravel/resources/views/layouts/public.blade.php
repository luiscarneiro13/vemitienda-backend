@php
    $store = $payload['store'] ?? null;
    $branch = $payload['branch'] ?? null;
    $metaTitle = $store['name'] ?? trim($__env->yieldContent('title', config('app.name')));
    $metaDescription = trim((string) ($store['description'] ?? ''));
    if ($metaDescription === '' && $store) {
        $branchCity = trim((string) ($branch['city'] ?? ''));
        $metaDescription = $branchCity !== ''
            ? "Catálogo de {$metaTitle} · {$branchCity}"
            : "Catálogo de {$metaTitle}";
    }
    $rawStoreLogo = $store['logo_url'] ?? null;
    $storeLogoUrl = $rawStoreLogo
        ? (preg_match('#^https?://#i', $rawStoreLogo) ? $rawStoreLogo : url($rawStoreLogo))
        : null;
    $rawOgImage = $store['og_image_url'] ?? null;
    $ogImageUrl = $rawOgImage
        ? (preg_match('#^https?://#i', $rawOgImage) ? $rawOgImage : url($rawOgImage))
        : $storeLogoUrl;
    $isGeneratedOgLogo = $ogImageUrl !== null && str_contains($ogImageUrl, 'og-logo.jpg');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <title>@yield('title', config('app.name'))</title>
        @if ($store)
            <meta name="description" content="{{ $metaDescription }}">
            <meta property="og:type" content="website">
            <meta property="og:site_name" content="{{ $metaTitle }}">
            <meta property="og:title" content="{{ $metaTitle }}">
            <meta property="og:description" content="{{ $metaDescription }}">
            <meta name="twitter:card" content="summary">
            <meta name="twitter:title" content="{{ $metaTitle }}">
            <meta name="twitter:description" content="{{ $metaDescription }}">
            @if ($ogImageUrl)
                <meta property="og:image" content="{{ $ogImageUrl }}">
                <meta property="og:image:secure_url" content="{{ $ogImageUrl }}">
                @if ($isGeneratedOgLogo)
                    <meta property="og:image:type" content="image/jpeg">
                    <meta property="og:image:width" content="512">
                    <meta property="og:image:height" content="512">
                @endif
                <meta property="og:image:alt" content="{{ $metaTitle }}">
                <meta name="twitter:image" content="{{ $ogImageUrl }}">
            @endif
            @if ($storeLogoUrl)
                <link rel="icon" href="{{ $storeLogoUrl }}">
                <link rel="apple-touch-icon" href="{{ $storeLogoUrl }}">
            @else
                <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
                <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
                <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
            @endif
        @else
            <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
            <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
            <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
        @endif
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/css/catalog.css', 'resources/js/app.js'])
        @if (isset($payload['settings']))
            <style>
                :root {
                    --cat-primary: {{ $payload['settings']['primary_color'] ?? '#a04100' }};
                    --cat-secondary: {{ $payload['settings']['secondary_color'] ?? '#b7131a' }};
                }
            </style>
        @endif
        @stack('styles')
    </head>
    <body class="font-sans antialiased {{ isset($payload['settings']) && ($payload['settings']['template_id'] ?? '') === 'dark_midnight' ? 'dark-mode bg-[#121212] text-[#f9fafb]' : 'bg-gray-50 text-gray-900' }}">
        @yield('content')
    </body>
</html>
