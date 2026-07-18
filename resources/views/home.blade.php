@extends('layouts.app')

@php
    $homeGalleryMeta = [
        'Chemistry' => ['tone' => 'chemistry', 'label' => 'Solution study', 'image' => 'chemistry-lab.svg'],
        'Physics' => ['tone' => 'physics', 'label' => 'Motion study', 'image' => 'physics-motion.svg'],
        'Electricity' => ['tone' => 'electricity', 'label' => 'Circuit study', 'image' => 'electricity-circuit.svg'],
    ];
    $homeGalleryImages = [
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
    $featured = $experiments->firstWhere('slug', 'chemical-reaction-rate') ?: ($experiments->first() ?? null);
@endphp

@section('content')
    <section class="hero card">
        <div class="hero-panel">
            <span class="hero-badge">Built for students and classrooms</span>
            <h1>Learn science with beautiful, interactive virtual labs</h1>
            <p>Launch safe simulations for physics, chemistry, and electricity. Change controls, preview lab tools, and open the full experiment browser when you are ready.</p>
            <div class="hero-actions">
                @if ($experiments->count())
                    <a class="button" href="{{ route('experiments.show', $experiments->random()) }}">Try a random experiment</a>
                @endif
                <a class="link-button" href="#experiments">Browse experiments</a>
            </div>
        </div>

        <div class="home-hero-lab">
            <div class="home-feature-card">
                <div class="home-feature-header">
                    <div>
                        <p class="muted">Featured experiment</p>
                        <h2>
                            <a href="{{ $featured ? route('experiments.show', $featured) : route('experiments.index') }}">{{ $featured ? $featured->name : 'Chemical Reaction Rate' }}</a>
                        </h2>
                    </div>
                    <span class="badge">{{ $featured ? $featured->category : 'Chemistry' }}</span>
                </div>
                <p class="muted">{{ $featured ? $featured->summary : 'A hands-on lab that helps students explore reactions safely.' }}</p>
                <div>
                    <a class="link-button" href="{{ $featured ? route('experiments.show', $featured) : route('experiments.index') }}">Open lab</a>
                </div>
            </div>

            <div class="home-lab-board" aria-hidden="true">
                <div class="home-lab-card home-lab-card-a"></div>
                <div class="home-lab-card home-lab-card-b"></div>
                <div class="home-lab-card home-lab-card-c"></div>
                <div class="home-meter">
                    <span></span>
                    <strong>{{ $experiments->count() }}</strong>
                    <small>labs</small>
                </div>
            </div>
        </div>
    </section>

    <section class="card visualization-panel home-preview-panel">
        <div class="vis-row">
            <div class="home-preview-grid">
                <div class="vis-beaker" aria-hidden>
                    <div id="beaker-fill" class="vis-liquids" style="height:40%; transition:height 350ms ease"></div>
                </div>

                <div>
                    <h3>Live preview</h3>
                    <p class="muted">Adjust the water level to preview the experiment visualization.</p>

                    <label class="vis-label">Water level: <span id="level-value">40%</span></label>
                    <input id="level" type="range" min="0" max="100" value="40" />

                    <div class="home-preview-actions">
                        <button id="run-btn" class="button">Run quick simulation</button>
                        <button id="random-btn" class="link-button">Random preview lab</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="experiments" class="home-experiments-section">
        <div class="chips home-category-row">
            <a class="chip active" href="{{ route('experiments.index') }}">All</a>
            @foreach ($categories as $cat)
                <a class="chip" href="{{ route('experiments.index', ['category' => $cat]) }}">{{ $cat }}</a>
            @endforeach
        </div>

        <div class="gallery-grid home-experiment-grid">
            @foreach ($experiments->take(2) as $index => $experiment)
                @php
                    $meta = $homeGalleryMeta[$experiment->category] ?? ['tone' => 'general', 'label' => 'Lab snapshot', 'image' => 'physics-motion.svg'];
                    $galleryImage = $homeGalleryImages[$experiment->slug] ?? $meta['image'];
                    $galleryImageUrl = asset('images/gallery/'.$galleryImage);
                @endphp
                <article class="gallery-card">
                    <a class="gallery-thumb gallery-thumb-{{ $meta['tone'] }}" href="{{ route('experiments.show', $experiment) }}" aria-label="Open {{ $experiment->name }}">
                        <img src="{{ $galleryImageUrl }}" alt="{{ $experiment->name }} experiment tools">
                    </a>

                    <div class="gallery-caption">
                        <div>
                            <span class="badge">{{ $experiment->category }}</span>
                            <h2>{{ $experiment->name }}</h2>
                        </div>
                        <p>{{ $experiment->summary }}</p>
                        <div class="gallery-meta-row">
                            <span>{{ $meta['label'] }}</span>
                            <a class="link-button home-experiment-link" href="{{ route('experiments.show', $experiment) }}">Open lab</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($experiments->count() > 6)
            <div class="home-more-card card">
                <div>
                    <h2 class="section-title">More labs are ready</h2>
                    <p class="lead">Use the full experiments page to search by lab name, filter by category, and preview each experiment image in a larger lightbox.</p>
                </div>
                <a class="button" href="{{ route('experiments.index') }}#experiment-browser">View all {{ $experiments->count() }} experiments</a>
            </div>
        @endif
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const experimentsIndexUrl = "{{ route('experiments.index') }}";
            const level = document.getElementById('level');
            const fill = document.getElementById('beaker-fill');
            const value = document.getElementById('level-value');
            const runBtn = document.getElementById('run-btn');
            const randomBtn = document.getElementById('random-btn');

            if (level && fill && value) {
                level.addEventListener('input', function (event) {
                    const pct = event.target.value + '%';
                    fill.style.height = pct;
                    value.textContent = pct;
                });
            }

            if (runBtn && level && fill) {
                runBtn.addEventListener('click', function () {
                    runBtn.disabled = true;
                    runBtn.textContent = 'Running...';
                    fill.style.transition = 'height 800ms ease-in-out';
                    const original = level.value;
                    level.value = Math.min(100, Number(original) + 20);
                    level.dispatchEvent(new Event('input'));
                    setTimeout(function () {
                        level.value = original;
                        level.dispatchEvent(new Event('input'));
                        runBtn.disabled = false;
                        runBtn.textContent = 'Run quick simulation';
                    }, 1200);
                });
            }

            if (randomBtn) {
                randomBtn.addEventListener('click', function () {
                    const items = Array.from(document.querySelectorAll('.home-experiment-link'));
                    if (!items.length) {
                        window.location = experimentsIndexUrl;
                        return;
                    }
                    const idx = Math.floor(Math.random() * items.length);
                    window.location = items[idx].href;
                });
            }
        });
    </script>
@endsection
