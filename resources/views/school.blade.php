@php
    $locale = app()->getLocale() === 'kh' ? 'kh' : 'en';
    $schoolNameKh = 'អេស អាយ ធី អេស';
    $schoolNameEn = 'SITS School';
    $title = $locale === 'kh' ? $schoolNameKh : $schoolNameEn;
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" class="h-full">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="theme-color" content="#3730a3" />

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $locale === 'kh' ? 'សាលា ' . $schoolNameKh : $schoolNameEn . ' — a bilingual school in Cambodia' }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&family=Noto+Sans+Khmer:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    />

    @vite(['resources/js/school/main.js'])
</head>
<body class="min-h-full bg-white text-brand-950 antialiased{{ $locale === 'kh' ? ' locale-kh' : '' }}">
    <div id="sits-app"></div>
</body>
</html>
