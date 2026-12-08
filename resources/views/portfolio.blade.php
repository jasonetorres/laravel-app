<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#08090c">
    @include('partials.theme-script')
    <title>Portfolio | {{ $profile['name'] }}</title>
    <meta name="description" content="Selected work from Jason Torres: AI agent builds, open-source code, community events, and developer content.">
    <meta name="author" content="Jason Torres">
    <link rel="canonical" href="{{ url('/portfolio') }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Jason Torres">
    <meta property="og:title" content="Portfolio | Jason Torres">
    <meta property="og:description" content="AI agent builds, open-source code, community events, and developer content.">
    <meta property="og:url" content="{{ url('/portfolio') }}">
    <meta property="og:image" content="{{ url($profile['photo']) }}">
    <meta property="og:image:alt" content="{{ $profile['photo_alt'] }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Portfolio | Jason Torres">
    <meta name="twitter:description" content="AI agent builds, open-source code, community events, and developer content.">
    <meta name="twitter:image" content="{{ url($profile['photo']) }}">
    @include('partials.fonts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ink font-sans text-mist antialiased">
    <a class="skip-link" href="#content">Skip to content</a>

    <header class="sticky top-0 z-20 border-b border-line bg-ink/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-x-6 gap-y-3 px-5 py-3 sm:px-8">
            <a href="{{ url('/') }}" class="rounded-sm text-sm font-medium text-fg outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-glow">
                Jason Torres
            </a>
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <nav aria-label="On this page" class="flex flex-wrap gap-x-5 gap-y-2 text-sm">
                    @foreach ($portfolio['sections'] as $section)
                        <a class="rounded-sm text-faint outline-none hover:text-fg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-glow" href="#{{ $section['id'] }}">{{ $section['nav'] }}</a>
                    @endforeach
                </nav>
                <button
                    id="theme-toggle"
                    type="button"
                    class="inline-flex min-h-11 items-center rounded-full border border-line bg-card px-3 text-sm text-fg outline-none hover:border-glow/50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-glow"
                    onclick="window.__toggleTheme()"
                >
                    <span class="sr-only">Switch to </span>
                    <span class="theme-to-light">light mode</span>
                    <span class="theme-to-dark">dark mode</span>
                </button>
            </div>
        </div>
    </header>

    <main id="content" tabindex="-1" class="mx-auto max-w-5xl scroll-mt-20 px-5 pb-24 outline-none sm:px-8">
        <section class="rise grid items-center gap-8 py-12 sm:grid-cols-[auto_1fr] sm:py-20" aria-labelledby="intro-heading">
            <img
                src="{{ $profile['photo'] }}"
                alt="{{ $profile['photo_alt'] }}"
                width="640"
                height="640"
                class="portrait h-28 w-28 rounded-2xl object-cover ring-1 ring-line sm:h-40 sm:w-40"
            >
            <div>
                <p class="text-xs uppercase tracking-[0.18em] text-glow">Portfolio</p>
                <h1 id="intro-heading" class="mt-3 text-4xl font-semibold leading-tight text-fg sm:text-5xl">
                    Selected work
                </h1>
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-mist sm:text-lg">{{ $portfolio['intro'] }}</p>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-faint">{{ $portfolio['reach'] }}</p>
                <ul class="mt-6 flex flex-wrap gap-2">
                    @foreach ($profile['links'] as $link)
                        <li>
                            <a
                                href="{{ $link['href'] }}"
                                class="inline-flex min-h-11 items-center rounded-full border border-line px-3.5 text-sm text-mist outline-none hover:border-glow/60 hover:text-fg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-glow"
                                @if (str_starts_with($link['href'], 'http')) target="_blank" rel="me noopener noreferrer" @endif
                            >
                                {{ $link['label'] }}
                                @if (str_starts_with($link['href'], 'http'))
                                    <span class="sr-only"> (opens in a new tab)</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        @foreach ($portfolio['sections'] as $section)
            <section id="{{ $section['id'] }}" class="{{ $loop->first ? 'rise' : 'mt-16 sm:mt-24' }} scroll-mt-24" aria-labelledby="{{ $section['id'] }}-heading">
                <div class="flex items-baseline gap-4">
                    <span class="text-xs text-glow" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h2 id="{{ $section['id'] }}-heading" class="text-2xl font-semibold text-fg sm:text-3xl">{{ $section['title'] }}</h2>
                </div>
                <ul class="mt-6 grid gap-3 {{ count($section['items']) > 2 ? 'sm:grid-cols-3' : 'sm:grid-cols-2' }}">
                    @foreach ($section['items'] as $item)
                        <li class="flex h-full flex-col rounded-2xl border border-line bg-card p-5">
                            <p class="text-[11px] uppercase tracking-[0.14em] text-glow">{{ $item['tag'] }}</p>
                            <h3 class="mt-3 text-lg font-medium leading-normal text-fg">{{ $item['title'] }}</h3>
                            <dl class="mt-3 space-y-3 text-sm leading-relaxed">
                                @foreach (['goal' => 'Goal', 'did' => 'What I did', 'outcome' => 'Outcome'] as $key => $label)
                                    @if (! empty($item[$key]))
                                        <div>
                                            @if (! empty($item['goal']) || $key !== 'did')
                                                <dt class="text-[11px] uppercase tracking-[0.14em] text-faint">{{ $label }}</dt>
                                            @endif
                                            <dd class="{{ $key === 'outcome' ? 'text-fg' : 'text-mist' }}">{{ $item[$key] }}</dd>
                                        </div>
                                    @endif
                                @endforeach
                            </dl>
                            @if (! empty($item['links']))
                                <ul class="mt-auto flex flex-wrap gap-2 pt-5">
                                    @foreach ($item['links'] as $link)
                                        <li>
                                            <a
                                                href="{{ $link['href'] }}"
                                                class="inline-flex min-h-9 items-center rounded-full border border-line px-3 text-sm text-mist outline-none hover:border-glow/60 hover:text-fg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-glow"
                                                @if (str_starts_with($link['href'], 'http')) target="_blank" rel="noopener noreferrer" @endif
                                            >
                                                {{ $link['label'] }}
                                                <span class="sr-only"> for {{ $item['title'] }}@if (str_starts_with($link['href'], 'http')) (opens in a new tab)@endif</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </main>

    @include('partials.footer', [
        'footerClass' => 'border-t border-line py-8 text-center',
        'footerTextClass' => 'text-sm text-faint',
    ])
</body>
</html>
