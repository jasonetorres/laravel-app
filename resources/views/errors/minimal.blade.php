<!DOCTYPE html>
<html lang="en" class="dark" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    @include('partials.fonts')
    <style>
        html, body {
            margin: 0;
            min-height: 100vh;
            background: #050505;
            color: #d1d5db;
            font-family: 'JetBrains Mono', monospace;
        }
        main {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .panel {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        h1 {
            margin: 0;
            padding-right: 1rem;
            border-right: 1px solid #374151;
            font-size: 1.125rem;
            font-weight: 500;
            color: #e5e7eb;
        }
        p {
            margin: 0;
            font-size: 1.125rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        a {
            color: #818cf8;
        }
    </style>
</head>
<body>
    <main>
        <div class="panel">
            <h1>@yield('code')</h1>
            <div>
                <p>@yield('message')</p>
                <p style="margin-top: 0.75rem; letter-spacing: 0; text-transform: none; font-size: 0.875rem;">
                    <a href="{{ url('/') }}">Back to Home</a>
                </p>
            </div>
        </div>
    </main>
</body>
</html>
