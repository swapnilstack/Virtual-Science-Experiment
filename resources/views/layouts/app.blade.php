<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'Virtual Science Lab') }}</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f4f7fb;
            color: #111827;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(59, 130, 246, 0.22), transparent 26%),
                        radial-gradient(circle at bottom right, rgba(236, 72, 153, 0.18), transparent 28%),
                        linear-gradient(180deg, #f9f8ff 0%, #ffffff 100%);
            color: #111827;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        html { scroll-behavior: smooth; }

        .page {
            max-width: 1180px;
            margin: 0 auto;
            padding: 28px 20px 40px;
        }

        .topbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            margin-bottom: 24px;
            padding: 18px 24px;
            background: #111827;
            color: #f8fafc;
            border-radius: 32px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.2);
        }

        .brand {
            font-size: clamp(1.3rem, 2.5vw, 2rem);
            font-weight: 800;
            letter-spacing: -0.04em;
            line-height: 1.02;
            color: #ffffff;
        }

        .brand span {
            color: #7c3aed;
        }

        .topbar-nav {
            display: flex;
            gap: 18px;
            align-items: center;
            flex-wrap: wrap;
        }

        .topbar-nav a {
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 600;
            padding: 10px 12px;
            border-radius: 999px;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .topbar-nav a:hover {
            background: rgba(255,255,255,0.08);
            color: #ffffff;
        }

        .topbar-actions {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .topbar-actions .button {
            background: linear-gradient(135deg, #ec4899, #db2777);
            color: #ffffff;
            border: none;
            box-shadow: 0 18px 40px rgba(219, 39, 119, 0.18);
        }

        .topbar-actions .link-button {
            border: 1px solid rgba(255,255,255,0.18);
            background: transparent;
            color: #f8fafc;
        }

        .topbar-actions .link-button:hover {
            background: rgba(255,255,255,0.08);
        }

        .intro {
            color: rgba(255,255,255,0.72);
            margin-top: 6px;
            max-width: 780px;
            font-size: 0.95rem;
            line-height: 1.8;
        }

        .card {
            background: radial-gradient(circle at top left, rgba(255, 255, 255, 0.95), #fdfcff);
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 32px;
            box-shadow: 0 32px 80px rgba(15, 23, 42, 0.08);
            padding: 32px;
            backdrop-filter: blur(12px);
        }

        .hero {
            display: grid;
            gap: 28px;
            grid-template-columns: 1.6fr 1fr;
            background: #ffffff;
            color: #0f172a;
            border: none;
            padding: 48px 42px;
            border-radius: 32px;
            box-shadow: 0 32px 90px rgba(15, 23, 42, 0.12);
        }

        .hero.dark {
            background: linear-gradient(135deg, #4338ca 0%, #2563eb 100%);
            color: #ffffff;
        }

        .hero-panel {
            display: grid;
            gap: 20px;
        }

        .hero .badge {
            background: rgba(255, 255, 255, 0.18);
            color: #ecfeff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .hero h1 {
            margin: 0;
            font-size: clamp(2.8rem, 5vw, 4.5rem);
            line-height: 1.02;
            max-width: 12ch;
        }

        .hero p {
            margin: 0;
            color: rgba(15, 23, 42, 0.8);
            font-size: 1.05rem;
            line-height: 1.9;
            max-width: 720px;
        }

        .hero.dark p {
            color: rgba(255, 255, 255, 0.9);
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            align-items: center;
            margin-top: 10px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.16), rgba(59, 130, 246, 0.14));
            color: #111827;
            font-weight: 700;
            letter-spacing: 0.01em;
            box-shadow: 0 14px 45px rgba(59, 130, 246, 0.08);
            border: 1px solid rgba(59, 130, 246, 0.18);
            max-width: fit-content;
        }

        .hero-flavor {
            display: grid;
            place-content: center;
            min-height: 260px;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.06);
        }

        .hero-flavor p {
            margin: 0;
            color: rgba(255, 255, 255, 0.85);
            font-size: 1rem;
            line-height: 1.8;
        }

        .section-title {
            font-size: 1.3rem;
            margin: 0 0 18px;
            color: #111827;
            position: relative;
            padding-left: 0.8rem;
        }

        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0.6rem;
            width: 5px;
            height: calc(100% - 0.2rem);
            border-radius: 999px;
            background: linear-gradient(180deg, #6366f1, #ec4899);
        }

        .section-content {
            display: grid;
            gap: 24px;
        }

        .grid {
            display: grid;
            gap: 24px;
        }

        .grid-3 {
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        }

        .grid-2 {
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        }

        .button,
        .link-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 20px;
            border-radius: 18px;
            border: none;
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease, opacity 0.18s ease;
            text-decoration: none;
            font-weight: 600;
        }

        .button {
            color: #ffffff;
            background: linear-gradient(135deg, #5b21b6, #2563eb);
            box-shadow: 0 18px 40px rgba(59, 130, 246, 0.25);
        }

        .button:hover,
        .link-button:hover {
            transform: translateY(-2px);
            opacity: 0.98;
        }

        .link-button {
            color: #4338ca;
            background: linear-gradient(135deg, #eff6ff, #fdf2f8);
            border: 1px solid rgba(59, 130, 246, 0.18);
        }

        .badge {
            display: inline-flex;
            padding: 10px 18px;
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.12), rgba(236, 72, 153, 0.14));
            color: #4338ca;
            font-size: 0.95rem;
            letter-spacing: 0.01em;
            font-weight: 700;
        }

        .filters {
            display: grid;
            gap: 18px;
            padding: 26px;
        }

        .filters-title {
            font-size: 1rem;
            font-weight: 700;
            color: #111827;
        }

        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border-radius: 999px;
            border: 1px solid transparent;
            background: #f8fafc;
            color: #334155;
            text-decoration: none;
            font-size: 0.95rem;
            transition: background 0.18s ease, transform 0.18s ease, border-color 0.18s ease;
        }

        .chip:hover {
            transform: translateY(-1px);
            background: #eef2ff;
        }

        .chip.active {
            background: #4338ca;
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.2);
        }

        .experiment-card {
            display: grid;
            gap: 16px;
            border-radius: 24px;
            overflow: hidden;
            position: relative;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .experiment-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 30px 70px rgba(15, 23, 42, 0.14);
        }

        .experiment-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.12), rgba(139, 92, 246, 0.08));
            pointer-events: none;
        }

        .experiment-card > * {
            position: relative;
            z-index: 1;
        }

        .experiment-card h2 {
            margin: 0;
            font-size: 1.15rem;
        }

        .experiment-card p {
            margin: 0;
            color: #475569;
            line-height: 1.75;
        }

        .experiment-card .card-footer {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
        }

        .muted {
            color: #64748b;
        }

        .control-box {
            display: grid;
            gap: 18px;
            border: 1px solid rgba(59, 130, 246, 0.24);
            border-radius: 32px;
            padding: 30px;
            background: linear-gradient(180deg, rgba(240, 249, 255, 0.98), rgba(255, 255, 255, 0.96));
            box-shadow: 0 30px 70px rgba(59, 130, 246, 0.08);
            backdrop-filter: blur(10px);
        }

        .control-box label {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            font-weight: 700;
            color: #111827;
        }

        .control-box .control-input-row {
            display: grid;
            gap: 12px;
            grid-template-columns: minmax(120px, 180px) minmax(180px, 1fr);
            align-items: center;
        }

        .control-box .control-input-row select,
        .control-box .control-input-row input[type="number"],
        .control-box .control-input-row input[type="range"] {
            border: 1px solid rgba(148, 163, 184, 0.75);
            border-radius: 18px;
            padding: 14px 16px;
            background: #ffffff;
            color: #0f172a;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.05);
            font: inherit;
        }

        .control-box .control-input-row input[type="range"] {
            touch-action: pan-y;
            width: 100%;
            accent-color: #4338ca;
        }

        .control-box .control-input-row input[type="number"] {
            width: 100%;
        }

        .control-box .limit-controls {
            display: grid;
            gap: 12px;
            padding: 14px;
            border-radius: 18px;
            background: rgba(59, 130, 246, 0.06);
            border: 1px solid rgba(59, 130, 246, 0.14);
        }

        .control-box .limit-controls label {
            font-weight: 600;
            color: #1e293b;
        }

        .control-box small {
            color: #475569;
            display: block;
            font-size: 0.95rem;
        }

        .unit-select {
            border: 1px solid rgba(148, 163, 184, 0.75);
            border-radius: 18px;
            padding: 14px 16px;
            background: #ffffff;
            color: #0f172a;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.05);
            font: inherit;
        }

        .result-card {
            display: grid;
            gap: 20px;
            padding: 30px;
            border-radius: 32px;
            background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
            border: 1px solid rgba(148, 163, 184, 0.2);
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.08);
        }

        .result-card strong {
            font-size: 1.02rem;
            color: #1f2937;
        }

        .result-card p {
            margin: 0;
            color: #334155;
            line-height: 1.8;
            white-space: pre-wrap;
        }

        .panel {
            display: grid;
            gap: 22px;
        }

        .panel-header {
            display: grid;
            gap: 18px;
        }

        .panel-header h1 {
            margin: 0;
            font-size: clamp(2rem, 3vw, 2.75rem);
            line-height: 1.05;
        }

        .panel-lead {
            margin: 0;
            color: #475569;
            line-height: 1.8;
        }

        .kpi-grid {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        }

        .metric {
            border-radius: 24px;
            padding: 22px;
            background: linear-gradient(135deg, #eff6ff, #f8f3ff);
            border: 1px solid rgba(203, 213, 225, 0.85);
            box-shadow: 0 10px 32px rgba(15, 23, 42, 0.05);
        }

        .metric strong {
            display: block;
            font-size: 1.2rem;
            margin-bottom: 8px;
        }

        .metric span {
            color: #475569;
        }

        .lead {
            color: #334155;
        }

        .footer {
            margin-top: 40px;
            font-size: 0.95rem;
            color: #475569;
            text-align: center;
        }

        .prose {
            display: grid;
            gap: 16px;
        }

        .prose p,
        .prose ul,
        .prose li {
            margin: 0;
            line-height: 1.8;
            color: #475569;
        }

        .prose ul {
            padding-left: 1.35rem;
        }

        .prose li {
            margin-bottom: 10px;
        }

        .code-block {
            background: #eef2ff;
            border: 1px solid rgba(165, 180, 252, 0.8);
            border-radius: 16px;
            padding: 18px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            color: #1e293b;
            white-space: pre-wrap;
            line-height: 1.7;
        }

        .visualization-panel {
            display: grid;
            gap: 18px;
            padding: 24px;
            border-radius: 28px;
            background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
            border: 1px solid rgba(148, 163, 184, 0.18);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8), 0 18px 60px rgba(15, 23, 42, 0.05);
        }

        .visualization-area {
            min-height: 220px;
            padding: 22px;
            border-radius: 28px;
            background: linear-gradient(180deg, rgba(238, 242, 255, 0.98), rgba(248, 250, 255, 0.96));
            display: grid;
            place-items: center;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(59, 130, 246, 0.12);
        }

        .visualization-placeholder {
            color: #475569;
            text-align: center;
            padding: 18px;
            font-style: italic;
        }

        .visualization-placeholder {
            color: #64748b;
            text-align: center;
            padding: 18px;
        }

        .vis-row {
            display: grid;
            gap: 10px;
            margin-bottom: 16px;
            padding: 14px 0;
        }

        .vis-label {
            font-weight: 700;
            color: #0f172a;
        }

        .vis-bar-wrap {
            display: grid;
            gap: 12px;
        }

        .vis-bar {
            height: 14px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .vis-bar-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 0.25s ease;
        }

        .vis-bar-value {
            font-size: 0.95rem;
            color: #334155;
            font-weight: 700;
        }

        .vis-note {
            color: #475569;
            font-size: 0.95rem;
        }

        .vis-plot-label {
            font-weight: 700;
            margin-bottom: 12px;
            color: #0f172a;
        }

        .vis-svg {
            width: 100%;
            max-width: 100%;
            border-radius: 18px;
            overflow: hidden;
            background: #f8fbff;
            box-shadow: inset 0 0 0 1px rgba(148, 163, 184, 0.12);
        }

        .vis-layers {
            position: relative;
            height: 16px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            margin-top: 10px;
        }

        .vis-layer {
            position: absolute;
            height: 100%;
            top: 0;
            border-radius: 999px;
            transition: width 0.25s ease;
        }

        .vis-layer-base {
            background: rgba(59, 130, 246, 0.35);
        }

        .vis-layer-top {
            background: rgba(251, 113, 133, 0.35);
        }

        .vis-bar-wrap {
            display: grid;
            gap: 8px;
        }

        .vis-bar {
            width: 100%;
            height: 16px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .vis-bar-fill {
            height: 100%;
            border-radius: 999px;
        }

        .vis-bar-value {
            color: #334155;
            font-size: 0.95rem;
        }

        .vis-plot-label {
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .vis-note {
            color: #475569;
            font-size: 0.95rem;
            margin-top: 10px;
        }

        .vis-svg {
            width: 100%;
            height: auto;
            border-radius: 18px;
        }

        .vis-beaker {
            width: 100%;
            max-width: 220px;
            height: 140px;
            border: 2px solid #7c3aed;
            border-radius: 0 0 30px 30px;
            position: relative;
            background: #eef2ff;
            margin: 0 auto;
            overflow: hidden;
        }

        .vis-liquids {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(180deg, #60a5fa, #1d4ed8);
            border-radius: 0 0 26px 26px;
        }

        .vis-layers {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 14px;
        }

        .vis-layer {
            height: 16px;
            border-radius: 999px;
            background: #c7d2fe;
            min-width: 40px;
        }

        .vis-layer-base {
            background: #c7d2fe;
        }

        .vis-layer-top {
            background: #4338ca;
        }

        .home-hero-lab {
            display: grid;
            gap: 18px;
            align-content: start;
        }

        .home-feature-card {
            display: grid;
            gap: 16px;
            background: #eff6ff;
            border: 1px solid rgba(147, 197, 253, 0.55);
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
        }

        .home-feature-card p {
            margin: 0;
            color: #475569;
        }

        .home-feature-card h2 {
            margin: 0;
            font-size: 1.45rem;
        }

        .home-feature-card h2 a {
            color: inherit;
            text-decoration: none;
        }

        .home-feature-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
        }

        .home-feature-header .muted {
            margin-bottom: 8px;
            font-weight: 800;
            color: #0f172a;
        }

        .home-lab-board {
            position: relative;
            min-height: 245px;
            overflow: hidden;
            border-radius: 28px;
            background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 45%, #fdf2f8 100%);
            border: 1px solid rgba(203, 213, 225, 0.75);
            box-shadow: 0 28px 65px rgba(15, 23, 42, 0.08);
        }

        .home-lab-card {
            position: absolute;
            border-radius: 20px;
            border: 7px solid #ffffff;
            box-shadow: 0 24px 46px rgba(15, 23, 42, 0.16);
            background-size: cover;
            background-position: center;
        }

        .home-lab-card-a {
            width: 52%;
            aspect-ratio: 1.25;
            left: 8%;
            top: 15%;
            transform: rotate(-8deg);
            background-image: url('/images/gallery/chemistry-lab.svg');
        }

        .home-lab-card-b {
            width: 48%;
            aspect-ratio: 1.2;
            right: 8%;
            top: 28%;
            transform: rotate(7deg);
            background-image: url('/images/gallery/electricity-circuit.svg');
        }

        .home-lab-card-c {
            width: 44%;
            aspect-ratio: 1.2;
            left: 30%;
            bottom: 8%;
            background-image: url('/images/gallery/physics-motion.svg');
        }

        .home-meter {
            position: absolute;
            left: 18px;
            bottom: 18px;
            display: grid;
            grid-template-columns: auto auto;
            align-items: center;
            gap: 3px 8px;
            padding: 12px 14px;
            border-radius: 18px;
            background: rgba(15, 23, 42, 0.88);
            color: #ffffff;
            box-shadow: 0 18px 34px rgba(15, 23, 42, 0.2);
        }

        .home-meter span {
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 6px rgba(34, 197, 94, 0.18);
        }

        .home-meter strong {
            font-size: 1.45rem;
            line-height: 1;
        }

        .home-meter small {
            grid-column: 1 / -1;
            color: rgba(255, 255, 255, 0.74);
            font-weight: 700;
        }

        .home-preview-panel {
            margin-top: 20px;
        }

        .home-preview-grid {
            display: grid;
            grid-template-columns: minmax(170px, 220px) minmax(0, 1fr);
            gap: 24px;
            align-items: center;
        }

        .home-preview-grid h3 {
            margin: 0 0 8px;
        }

        .home-preview-grid p {
            margin: 0 0 12px;
        }

        .home-preview-grid input[type="range"] {
            width: 100%;
            margin-top: 8px;
            accent-color: #4338ca;
        }

        .home-preview-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        .home-experiments-section {
            display: grid;
            gap: 24px;
            margin-top: 32px;
            scroll-margin-top: 24px;
        }

        .home-section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 24px;
            padding: 30px;
            border-radius: 28px;
            background: #ffffff;
            border: 1px solid rgba(203, 213, 225, 0.75);
            box-shadow: 0 24px 70px rgba(15, 23, 42, 0.08);
        }

        .home-section-heading > div {
            display: grid;
            gap: 12px;
            max-width: 720px;
        }

        .home-section-heading h2 {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3.2rem);
            line-height: 1.04;
            color: #0f172a;
        }

        .home-section-heading p {
            margin: 0;
            color: #475569;
            line-height: 1.8;
        }

        .home-category-row {
            padding: 0 2px;
        }

        .home-experiment-grid .gallery-card:nth-child(1) {
            grid-row: span 1;
        }

        .home-more-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .home-more-card .section-title {
            margin-bottom: 8px;
        }

        .home-more-card .lead {
            margin: 0;
        }

        .gallery-shell {
            display: grid;
            gap: 24px;
            margin-top: 28px;
        }

        .gallery-hero-preview {
            position: relative;
            min-height: 340px;
            border-radius: 28px;
            overflow: hidden;
            background: linear-gradient(135deg, #eff6ff 0%, #fdf2f8 48%, #ecfeff 100%);
            border: 1px solid rgba(203, 213, 225, 0.8);
        }

        .gallery-stack {
            position: absolute;
            width: 54%;
            aspect-ratio: 4 / 3;
            border-radius: 22px;
            box-shadow: 0 26px 55px rgba(15, 23, 42, 0.18);
            border: 8px solid #ffffff;
        }

        .gallery-stack-one {
            left: 9%;
            top: 16%;
            background: linear-gradient(135deg, #38bdf8, #2563eb);
            transform: rotate(-8deg);
        }

        .gallery-stack-two {
            right: 8%;
            top: 28%;
            background: linear-gradient(135deg, #fb7185, #f97316);
            transform: rotate(7deg);
        }

        .gallery-stack-three {
            left: 24%;
            bottom: 8%;
            background: linear-gradient(135deg, #22c55e, #14b8a6);
        }

        .gallery-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
            padding: 24px;
        }

        .gallery-toolbar .section-title {
            margin-bottom: 8px;
        }

        .gallery-toolbar .lead {
            margin: 0;
        }

        .gallery-search {
            display: grid;
            gap: 8px;
            min-width: min(320px, 100%);
            color: #0f172a;
            font-weight: 700;
        }

        .gallery-search input {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            padding: 13px 15px;
            font: inherit;
            color: #0f172a;
            background: #f8fafc;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }

        .gallery-search input:focus {
            border-color: #4338ca;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(67, 56, 202, 0.12);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 22px;
            align-items: stretch;
        }

        .gallery-card {
            display: grid;
            grid-template-rows: auto 1fr;
            overflow: hidden;
            border-radius: 24px;
            background: #ffffff;
            border: 1px solid rgba(203, 213, 225, 0.8);
            box-shadow: 0 22px 55px rgba(15, 23, 42, 0.08);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .gallery-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 32px 75px rgba(15, 23, 42, 0.14);
        }

        .gallery-card.featured {
            grid-column: span 2;
        }

        .gallery-thumb,
        .gallery-lightbox-art {
            position: relative;
            display: block;
            width: 100%;
            border: 0;
            overflow: hidden;
        }

        .gallery-thumb {
            height: 250px;
            padding: 0;
            cursor: pointer;
            background: #f8fafc;
        }

        .gallery-thumb img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.32s ease;
        }

        .gallery-card:hover .gallery-thumb img {
            transform: scale(1.04);
        }

        .gallery-thumb-chemistry {
            background: #ccfbf1;
        }

        .gallery-thumb-physics {
            background: #dbeafe;
        }

        .gallery-thumb-electricity {
            background: #ffedd5;
        }

        .gallery-thumb-general {
            background: #eef2ff;
        }

        .gallery-caption {
            display: grid;
            gap: 16px;
            padding: 22px;
        }

        .gallery-caption h2 {
            margin: 12px 0 0;
            font-size: 1.16rem;
            color: #0f172a;
        }

        .gallery-caption p {
            margin: 0;
            color: #475569;
            line-height: 1.7;
        }

        .gallery-meta-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            color: #64748b;
            font-size: 0.95rem;
            font-weight: 700;
        }

        .gallery-empty {
            padding: 22px;
        }

        .gallery-lightbox {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: grid;
            place-items: center;
            padding: 24px;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.18s ease;
        }

        .gallery-lightbox[aria-hidden="false"] {
            opacity: 1;
            pointer-events: auto;
        }

        .gallery-lightbox-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(8px);
        }

        .gallery-lightbox-panel {
            position: relative;
            display: grid;
            grid-template-columns: minmax(260px, 1.2fr) minmax(260px, 0.8fr);
            width: min(960px, 100%);
            max-height: min(760px, 92vh);
            overflow: auto;
            border-radius: 28px;
            background: #ffffff;
            box-shadow: 0 40px 120px rgba(0, 0, 0, 0.35);
        }

        .gallery-lightbox-art {
            height: 100%;
            min-height: 420px;
            object-fit: cover;
            background: #f8fafc;
            cursor: default;
        }

        .gallery-lightbox-copy {
            display: grid;
            align-content: center;
            gap: 18px;
            padding: 34px;
        }

        .gallery-lightbox-copy h2 {
            margin: 0;
            color: #0f172a;
            font-size: clamp(1.6rem, 3vw, 2.45rem);
            line-height: 1.08;
        }

        .gallery-lightbox-copy p {
            margin: 0;
            color: #334155;
            line-height: 1.8;
        }

        .gallery-close {
            position: absolute;
            top: 14px;
            right: 14px;
            z-index: 2;
            width: 40px;
            height: 40px;
            border: 0;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.86);
            color: #ffffff;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
        }

        .lightbox-open {
            overflow: hidden;
        }

        @media (max-width: 980px) {
            .hero { grid-template-columns: 1fr; }
            .topbar { justify-content: center; text-align: center; }
            .topbar-nav { justify-content: center; }
            .topbar-actions { justify-content: center; }
            .hero-flavor { min-height: auto; }
            .gallery-card.featured { grid-column: span 1; }
            .gallery-toolbar { align-items: stretch; flex-direction: column; }
            .gallery-lightbox-panel { grid-template-columns: 1fr; }
            .gallery-lightbox-art { min-height: 300px; }
            .home-section-heading,
            .home-more-card {
                align-items: stretch;
                flex-direction: column;
            }
        }

        @media (max-width: 760px) {
            .page { padding: 20px 16px 32px; }
            .hero { padding: 28px 24px; }
            .card { padding: 22px; }
            .button, .link-button { width: 100%; }
            .hero-actions { flex-direction: column; align-items: stretch; }
            .grid-3, .grid-2 { grid-template-columns: 1fr; }
            .kpi-grid { grid-template-columns: 1fr; }
            .experiment-card { padding: 22px; }
            .gallery-grid { grid-template-columns: 1fr; }
            .gallery-thumb { min-height: 210px; }
            .gallery-lightbox { padding: 14px; }
            .gallery-lightbox-copy { padding: 24px; }
            .home-feature-card,
            .home-section-heading {
                padding: 22px;
            }
            .home-lab-board {
                min-height: 210px;
            }
            .home-preview-grid {
                grid-template-columns: 1fr;
                justify-items: stretch;
            }
            .home-preview-grid .vis-beaker {
                max-width: none;
            }
            .home-preview-actions {
                flex-direction: column;
            }
        }

        /* Auth page centering */
        .auth-main {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 120px);
            gap: 14px;
            padding: 20px 16px 40px;
        }

        .auth-hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="page">
        @if (! Route::is('login') && ! Route::is('register'))
            <header class="topbar">
                <div>
                    <div class="brand">Virtual <span>Science</span> Lab</div>
                    <div class="intro">Safe, accessible virtual experiments for physics, chemistry, and electricity.</div>
                </div>

                <nav class="topbar-nav">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('experiments.index') }}">Experiments</a>
                </nav>

                <div class="topbar-actions">
                    @auth
                        <span class="chip active">Hi, {{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="link-button">Log out</button>
                        </form>
                    @else
                        <a class="link-button" href="{{ route('login') }}">Log in</a>
                        <a class="button" href="{{ route('register') }}">Register</a>
                    @endauth
                </div>
            </header>
            <main>@yield('content')</main>
        @else
            <header class="topbar auth-topbar" style="background:transparent;box-shadow:none;padding:0;margin-bottom:0;">
            </header>

            <main class="auth-main">
                <div class="auth-hero">
                    <div class="brand" style="color:#111827;">Virtual <span>Science</span> Lab</div>
                    <a class="link-button" href="{{ route('home') }}" style="background:transparent;color:#111827;border:1px solid rgba(0,0,0,0.06);padding:8px 12px;border-radius:8px;">Back to home</a>
                </div>

                @yield('content')
            </main>
        @endif

        <footer class="footer">Built with Laravel for safe virtual science learning. Use the controls on each experiment to see results instantly.</footer>
    </div>
</body>
</html>
