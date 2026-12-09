@php
    $metaData = $meta ?? [];
    $metaTitle = $metaData['title'] ?? config('app.name', 'Paguyuban Purna Nindya');
    $metaDescription = $metaData['description'] ?? 'Wadah silaturahmi keluarga besar purna bakti PT Nindya Karya. Informasi berita, galeri kegiatan, dokumen, dan direktori anggota.';
    $rawImage = $metaData['image'] ?? '/images/Pengukuhan.jpeg';
    $metaImage = str_starts_with($rawImage, 'http://') || str_starts_with($rawImage, 'https://')
        ? $rawImage
        : url($rawImage);
    $metaType = $metaData['type'] ?? 'website';
    $metaUrl = $metaData['url'] ?? url()->current();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ $metaTitle }}</title>
        <link rel="icon" type="image/webp" href="{{ asset('images/Purna Nindya Connection Logo.webp') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

        <meta name="description" content="{{ $metaDescription }}">
        <meta property="og:site_name" content="Paguyuban Purna Nindya">
        <meta property="og:locale" content="id_ID">
        <meta property="og:type" content="{{ $metaType }}">
        <meta property="og:title" content="{{ $metaTitle }}">
        <meta property="og:description" content="{{ $metaDescription }}">
        <meta property="og:image" content="{{ $metaImage }}">
        <meta property="og:url" content="{{ $metaUrl }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $metaTitle }}">
        <meta name="twitter:description" content="{{ $metaDescription }}">
        <meta name="twitter:image" content="{{ $metaImage }}">

        @fonts

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
