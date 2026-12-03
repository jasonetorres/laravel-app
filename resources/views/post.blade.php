@extends('layouts.article', [
    'title' => $post['title'],
    'description' => $post['subtitle'] ?? $post['title'],
    'canonical' => url()->current(),
    'date' => \Carbon\Carbon::parse($post['publishedAt'])->toDateString(),
    'dateLabel' => \Carbon\Carbon::parse($post['publishedAt'])->format('F j, Y'),
    'image' => $post['coverImage']['url'] ?? null,
    'imageAlt' => $post['title'],
    'subtitle' => $post['subtitle'] ?? null,
])

@push('head')
    <style>
        .hashnode-content h2 {
            font-size: 1.875rem;
            line-height: 2.25rem;
            font-weight: 700;
            color: #818cf8;
            margin-bottom: 1.5rem;
            border-bottom-width: 1px;
            border-color: #1f2937;
            padding-bottom: 0.75rem;
            margin-top: 3rem;
        }
        .hashnode-content h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: white;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }
        .hashnode-content p {
            margin-bottom: 1.5rem;
            color: #9ca3af;
            line-height: 1.75;
        }
        .hashnode-content ul {
            list-style-type: disc;
            list-style-position: inside;
            color: #9ca3af;
            padding-left: 1rem;
            margin-bottom: 2rem;
        }
        .hashnode-content li {
            margin-bottom: 0.5rem;
        }
        .hashnode-content strong {
            color: #e4e4e7;
            font-weight: 700;
        }
        .hashnode-content a {
            color: #818cf8;
            text-decoration: none;
        }
        .hashnode-content a:hover {
            color: #a5b4fc;
        }
        .hashnode-content img {
            border-radius: 0.75rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            margin: 2.5rem auto;
            max-width: 100%;
        }
        .hashnode-content pre {
            background: transparent;
            padding: 0;
            margin: 0;
        }
    </style>
@endpush

@section('hero')
    @if (isset($post['coverImage']['url']))
        <img
            src="{{ $post['coverImage']['url'] }}"
            alt="{{ $post['title'] }}"
            class="mx-auto mb-12 max-w-full rounded-xl border border-white/10 shadow-2xl"
        />
    @endif
@endsection

@section('content')
    <div class="hashnode-content space-y-6" id="post-content">
        {!! $post['content']['html'] !!}
    </div>
@endsection

@section('footer')
    <div class="mt-24 border-t border-gray-800 pt-12 text-center">
        <p class="text-sm text-gray-600">
            Originally published on <a href="https://hashnode.com" class="hover:text-indigo-400">Hashnode</a> • {{ \Carbon\Carbon::parse($post['publishedAt'])->format('F j, Y') }}
        </p>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const codeBlocks = document.querySelectorAll('.hashnode-content pre');

            codeBlocks.forEach(pre => {
                let language = 'Terminal';
                const codeElement = pre.querySelector('code');
                const classString = (pre.className + ' ' + (codeElement ? codeElement.className : '')).toLowerCase();
                const match = classString.match(/(?:language|lang)-([a-z0-9+#-]+)/);

                if (match && match[1]) {
                    language = match[1].toUpperCase();
                } else {
                    const fallbackMatch = classString.match(/\bhljs\s+([a-z0-9+#-]+)/);
                    if (fallbackMatch && fallbackMatch[1]) {
                        language = fallbackMatch[1].toUpperCase();
                    }
                }

                if (language === 'JS') language = 'JAVASCRIPT';
                if (language === 'TS') language = 'TYPESCRIPT';
                if (language === 'SH') language = 'BASH';

                const wrapper = document.createElement('div');
                wrapper.className = "rounded-xl overflow-hidden bg-[#111] border border-white/10 shadow-2xl shadow-indigo-500/10 my-8 transform hover:scale-[1.01] transition-transform duration-300";

                const header = document.createElement('div');
                header.className = "flex items-center px-4 py-3 bg-[#161616] border-b border-white/5";
                header.innerHTML = `
                    <div class="flex space-x-2">
                        <div class="w-3 h-3 rounded-full bg-[#ff5f56]"></div>
                        <div class="w-3 h-3 rounded-full bg-[#ffbd2e]"></div>
                        <div class="w-3 h-3 rounded-full bg-[#27c93f]"></div>
                    </div>
                    <div class="flex-1 text-center mr-12">
                        <span class="text-xs text-zinc-500 font-medium font-mono">${language}</span>
                    </div>
                `;

                const contentDiv = document.createElement('div');
                contentDiv.className = "p-6 overflow-x-auto";
                pre.className = "font-mono text-sm text-gray-300 leading-relaxed whitespace-pre";
                pre.parentNode.insertBefore(wrapper, pre);
                contentDiv.appendChild(pre);
                wrapper.appendChild(header);
                wrapper.appendChild(contentDiv);
            });
        });
    </script>
@endpush
