<!DOCTYPE html>
<html lang="en" class="dark" data-theme="dark">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    @php
        $author = $author ?? 'Jason Torres';
        $subtitle = $subtitle ?? null;
        $date = $date ?? null;
        $dateLabel = $dateLabel ?? null;
        $image = $image ?? null;
        $imageAlt = $imageAlt ?? null;
        $canonicalUrl = str_starts_with($canonical, 'http') ? $canonical : url($canonical);
        $imageUrl = $image ? (str_starts_with($image, 'http') ? $image : url($image)) : null;
    @endphp
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="author" content="{{ $author ?? 'Jason Torres' }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Jason Torres">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if (! empty($imageUrl))
        <meta property="og:image" content="{{ $imageUrl }}">
        @if (! empty($imageAlt))
            <meta property="og:image:alt" content="{{ $imageAlt }}">
        @endif
    @endif
    @if (! empty($date))
        <meta property="article:published_time" content="{{ $date }}">
    @endif
    <meta property="article:author" content="{{ $author ?? 'Jason Torres' }}">
    <meta name="twitter:card" content="{{ empty($imageUrl) ? 'summary' : 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    @if (! empty($imageUrl))
        <meta name="twitter:image" content="{{ $imageUrl }}">
        @if (! empty($imageAlt))
            <meta name="twitter:image:alt" content="{{ $imageAlt }}">
        @endif
    @endif
    @include('partials.fonts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="antialiased bg-[#050505] text-gray-300 font-sans min-h-screen selection:bg-indigo-500 selection:text-white">

<main class="max-w-3xl mx-auto px-6 py-20">
    <a
        href="/"
        class="group inline-flex items-center text-sm font-medium text-gray-500 hover:text-indigo-400 transition-colors mb-16"
    >
        <svg
            class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Back to Home
    </a>

    <article>
        <header class="mb-16">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-white mb-4 tracking-tight leading-tight">
                {{ $title }}
            </h1>

            @if (! empty($subtitle))
                <p class="mb-6 text-xl leading-relaxed text-gray-400">{{ $subtitle }}</p>
            @endif

            <p class="mb-8 text-sm text-gray-500">
                {{ $author ?? 'Jason Torres' }}
                @if (! empty($dateLabel))
                    <span aria-hidden="true"> · </span>
                    <time @if (! empty($date)) datetime="{{ $date }}" @endif>{{ $dateLabel }}</time>
                @endif
            </p>

            @yield('hero')
        </header>

        <div class="article-body space-y-20">
            @yield('content')
        </div>

        @hasSection('footer')
            @yield('footer')
        @else
            <div class="mt-24 pt-12 border-t border-gray-800 text-center">
                <p class="text-gray-600 text-sm">Jason Torres &copy; {{ date('Y') }}. All rights reserved.</p>
            </div>
        @endif
    </article>
</main>

@stack('scripts')
</body>
</html>
