@extends('layouts.app')

@php
    $galleryMeta = [
        'Chemistry' => ['tone' => 'chemistry', 'label' => 'Solution study', 'detail' => 'Beakers, pH shifts, and reaction changes', 'image' => 'chemistry-lab.svg'],
        'Physics' => ['tone' => 'physics', 'label' => 'Motion study', 'detail' => 'Forces, energy, lenses, and measured motion', 'image' => 'physics-motion.svg'],
        'Electricity' => ['tone' => 'electricity', 'label' => 'Circuit study', 'detail' => 'Current paths, resistance, and stored charge', 'image' => 'electricity-circuit.svg'],
    ];
    $galleryImages = [
        'ph-strong-acid' => 'chemistry-lab.svg',
        'chemical-reaction-rate' => 'chemistry-lab.svg',
        'molarity-calculator' => 'chemistry-lab.svg',
        'ohms-law-circuit' => 'electricity-circuit.svg',
        'capacitor-discharge' => 'electricity-circuit.svg',
        'projectile-motion' => 'physics-motion.svg',
        'thermal-expansion' => 'energy-tools.svg',
        'hookes-law' => 'energy-tools.svg',
        'energy-conservation' => 'energy-tools.svg',
        'lens-optics' => 'optics-tools.svg',
    ];
@endphp

@section('content')
    <section id="experiment-browser" class="gallery-shell">
        <div class="gallery-toolbar card">
            <div>
                <h2 class="section-title">{{ $category ? $category.' experiments' : 'Experiment gallery' }}</h2>
                <p class="lead">Use filters or search to find experiment snapshots quickly.</p>
            </div>

            <label class="gallery-search">
                <span>Search experiments</span>
                <input id="gallery-search" type="search" placeholder="Search by lab or category">
            </label>
        </div>

        <div class="card filters">
            <div class="filters-title">Filter by category</div>
            <div class="chips" id="gallery-filters">
                <a class="chip {{ empty($category) ? 'active' : '' }}" href="{{ route('experiments.index') }}" data-filter="all">All</a>
                @foreach ($categories as $cat)
                    <a class="chip {{ $category === $cat ? 'active' : '' }}" href="{{ route('experiments.index', ['category' => $cat]) }}" data-filter="{{ $cat }}">{{ $cat }}</a>
                @endforeach
            </div>
        </div>

        @if ($experiments->isEmpty())
            <div class="card">
                <p class="muted">No experiments found for this category. Try selecting a different category or view all labs.</p>
            </div>
        @endif

        <div class="gallery-grid" id="gallery-grid">
            @foreach ($experiments as $index => $experiment)
                @php
                    $meta = $galleryMeta[$experiment->category] ?? ['tone' => 'general', 'label' => 'Lab snapshot', 'detail' => 'Interactive science learning', 'image' => 'physics-motion.svg'];
                    $galleryImage = $galleryImages[$experiment->slug] ?? $meta['image'];
                    $galleryImageUrl = asset('images/gallery/'.$galleryImage);
                @endphp
                <article
                    class="gallery-card"
                    data-gallery-card
                    data-title="{{ $experiment->name }}"
                    data-category="{{ $experiment->category }}"
                    data-summary="{{ $experiment->summary }}"
                    data-detail="{{ $meta['detail'] }}"
                    data-url="{{ route('experiments.show', $experiment) }}"
                    data-image="{{ $galleryImageUrl }}"
                >
                    <button class="gallery-thumb gallery-thumb-{{ $meta['tone'] }}" type="button" aria-label="Preview {{ $experiment->name }}">
                        <img src="{{ $galleryImageUrl }}" alt="{{ $experiment->name }} experiment tools">
                    </button>

                    <div class="gallery-caption">
                        <div>
                            <span class="badge">{{ $experiment->category }}</span>
                            <h2>{{ $experiment->name }}</h2>
                        </div>
                        <p>{{ $experiment->summary }}</p>
                        <div class="gallery-meta-row">
                            <span>{{ $meta['label'] }}</span>
                            <a class="link-button" href="{{ route('experiments.show', $experiment) }}">Open lab</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="card gallery-empty" id="gallery-empty" hidden>
            <p class="muted">No experiments match that search. Clear the search or choose another category.</p>
        </div>
    </section>

    <div class="gallery-lightbox" id="gallery-lightbox" aria-hidden="true">
        <div class="gallery-lightbox-backdrop" data-close-lightbox></div>
        <div class="gallery-lightbox-panel" role="dialog" aria-modal="true" aria-labelledby="gallery-lightbox-title">
            <button class="gallery-close" type="button" data-close-lightbox aria-label="Close preview">x</button>
            <img class="gallery-lightbox-art" id="gallery-lightbox-art" src="" alt="">
            <div class="gallery-lightbox-copy">
                <span class="badge" id="gallery-lightbox-category"></span>
                <h2 id="gallery-lightbox-title"></h2>
                <p id="gallery-lightbox-summary"></p>
                <p class="muted" id="gallery-lightbox-detail"></p>
                <a class="button" id="gallery-lightbox-link" href="#">Open experiment</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const search = document.getElementById('gallery-search');
            const cards = Array.from(document.querySelectorAll('[data-gallery-card]'));
            const empty = document.getElementById('gallery-empty');
            const lightbox = document.getElementById('gallery-lightbox');
            const lightboxArt = document.getElementById('gallery-lightbox-art');
            const title = document.getElementById('gallery-lightbox-title');
            const category = document.getElementById('gallery-lightbox-category');
            const summary = document.getElementById('gallery-lightbox-summary');
            const detail = document.getElementById('gallery-lightbox-detail');
            const link = document.getElementById('gallery-lightbox-link');

            function filterGallery() {
                const term = (search && search.value ? search.value : '').trim().toLowerCase();
                let visible = 0;

                cards.forEach(function (card) {
                    const haystack = [
                        card.dataset.title,
                        card.dataset.category,
                        card.dataset.summary,
                        card.dataset.detail
                    ].join(' ').toLowerCase();
                    const match = haystack.includes(term);
                    card.hidden = !match;
                    if (match) visible += 1;
                });

                if (empty) empty.hidden = visible > 0;
            }

            function openLightbox(card) {
                title.textContent = card.dataset.title;
                category.textContent = card.dataset.category;
                summary.textContent = card.dataset.summary;
                detail.textContent = card.dataset.detail;
                link.href = card.dataset.url;
                lightboxArt.src = card.dataset.image;
                lightboxArt.alt = card.dataset.title + ' experiment tools';
                lightbox.setAttribute('aria-hidden', 'false');
                document.body.classList.add('lightbox-open');
            }

            function closeLightbox() {
                lightbox.setAttribute('aria-hidden', 'true');
                lightboxArt.src = '';
                lightboxArt.alt = '';
                document.body.classList.remove('lightbox-open');
            }

            if (search) {
                search.addEventListener('input', filterGallery);
            }

            cards.forEach(function (card) {
                const thumb = card.querySelector('.gallery-thumb');
                if (thumb) {
                    thumb.addEventListener('click', function () {
                        openLightbox(card);
                    });
                }
            });

            document.querySelectorAll('[data-close-lightbox]').forEach(function (button) {
                button.addEventListener('click', closeLightbox);
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeLightbox();
                }
            });
        });
    </script>
@endsection
