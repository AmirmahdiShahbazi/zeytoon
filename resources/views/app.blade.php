@php
    $branding = $page['props']['branding'] ?? [];
    $isAdmin = str_starts_with(request()->path(), 'admin');
    $siteTitle = $isAdmin ? 'پنل مدیریت زیتون' : ($branding['restaurant_name'] ?? 'وب‌سایت رستوران');
@endphp
<!DOCTYPE html>
<html
    lang="fa"
    dir="rtl"
    class="scroll-smooth"
    @if(! $isAdmin && ! empty($branding))
        style="--color-primary: {{ $branding['primary_color'] ?? '#293D2F' }}; --color-secondary: {{ $branding['secondary_color'] ?? '#C87955' }}; --color-background: {{ $branding['background_color'] ?? '#F7F5EF' }};"
    @endif
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>{{ $siteTitle }}</title>

    @if(! empty($branding['logo']))
        <link rel="icon" href="{{ $branding['logo'] }}">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="bg-cream text-ink antialiased selection:bg-olive selection:text-white">
    @inertia
</body>
</html>