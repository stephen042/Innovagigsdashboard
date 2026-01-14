@if(is_array($data))
<div style="display:flex;flex-direction:column;gap:40px;padding: 20px 10px;">

    <h2 class="text-2xl font-semibold dark:text-white">
        Lesson Attachments
    </h2>

    @foreach($data as $block)

    {{-- ================= IMAGES ================= --}}
    @if($block['type'] === 'images')
    <style>
        .image-strip {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scrollbar-width: none;
        }

        .image-strip::-webkit-scrollbar {
            display: none;
        }

        .lesson-image-item {
            flex: 0 0 100%;
            min-width: 100%;
            scroll-snap-align: center;
        }

        @media (min-width: 1024px) {
            .lesson-image-item {
                flex: 0 0 calc(33.333% - 11px);
                min-width: calc(33.333% - 11px);
            }
        }

        .lesson-image-item img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 16px;
        }
    </style>

    <h3 class="text-xl font-medium" style="margin: 10px">Image attachments</h3>
    <div class="relative">
        {{-- LEFT --}}
        <button
            onclick="this.parentElement.querySelector('.image-strip').scrollBy({ left: -window.innerWidth, behavior: 'smooth' })"
            style="position:absolute;left:8px;top:50%;transform:translateY(-50%);z-index:10;">
            <span style="color: wheat;font-size:30px;"> ◀ </span>
        </button>

        {{-- STRIP --}}
        <div class="image-strip">
            @foreach($block['files'] as $file)
            <div class="lesson-image-item">
                <a href="{{ $file['url'] }}" target="_blank">
                    <img loading="lazy" decoding="async" src="{{ $file['url'] }}" alt="{{ $file['name'] ?? '' }}">
                </a>
            </div>
            @endforeach
        </div>

        {{-- RIGHT --}}
        <button
            onclick="this.parentElement.querySelector('.image-strip').scrollBy({ left: window.innerWidth, behavior: 'smooth' })"
            style="position:absolute;right:8px;top:50%;transform:translateY(-50%);z-index:10;">
            <span style="color: wheat; font-size:30px;">▶</span>
        </button>

    </div>
    @endif


    {{-- ================= LINKS ================= --}}
    @if($block['type'] === 'links')
    <h3 class="text-xl font-medium" style="margin: 10px">Link attachments</h3>
    <div class="flex flex-col gap-3">
        @foreach($block['items'] as $link)
        <a href="{{ $link['url'] }}" target="_blank"
            class="flex items-center justify-between px-5 py-4 rounded-xl border-gray-200 dark:border-gray-800 hover:shadow-md transition-all no-underline">

            <div class="flex items-center gap-3">
                <span>🔗</span>
                <span class="font-medium">
                    {{ $link['title'] ?? 'Visit link' }}
                </span>
            </div>
            →
        </a>
        @endforeach
    </div>
    @endif

    @endforeach

</div>
@endif