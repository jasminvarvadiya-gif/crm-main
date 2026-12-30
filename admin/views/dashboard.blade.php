@extends('layouts.app')

@section('heading', 'Dashboard')

@section('styles')
<style>
  /* =====================================================================
     AMPLIFY ATELIER — Master-Class Asymmetric Executive Cockpit
     Swiss Chronograph Dial · Stepped Funnel Telemetry · Sticky Live Rail
     Harmonized for Warm-White Light Mode, Dark Mode & Any Custom Accent
     Zero external libraries · Pure CSS + Inline SVG + Vanilla JS
     ===================================================================== */
  .at {
    color: var(--text-primary);
    display: grid;
    grid-template-columns: minmax(0, 1fr) 348px;
    gap: 18px;
    align-items: start;
  }

  .at-main {
    display: grid;
    gap: 16px;
    min-width: 0;
  }

  .at-rail {
    display: grid;
    gap: 14px;
    position: sticky;
    top: 82px;
    min-width: 0;
  }

  /* Shared crisp surface with subtle top rim light */
  .at-card {
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: 18px;
    box-shadow: var(--shadow-xs);
    position: relative;
    overflow: hidden;
    min-width: 0;
  }
  html[data-theme="dark"] .at-card {
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.045), 0 8px 24px -16px rgba(0, 0, 0, 0.65);
  }

  .at-label {
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.09em;
    text-transform: uppercase;
    color: var(--text-muted);
  }
  .at-num {
    font-variant-numeric: tabular-nums;
    letter-spacing: -0.035em;
  }
  .at-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
  }

  /* ---- 1. Editorial Identity Header ---- */
  .at-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding: 2px 2px 4px;
  }
  .at-kicker {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 5px;
  }
  .at-live-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.55);
    animation: atPulse 2.4s ease-out infinite;
  }
  @keyframes atPulse {
    0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.5); }
    70% { box-shadow: 0 0 0 7px rgba(16, 185, 129, 0); }
    100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
  }
  .at-clock {
    padding: 1.5px 7px;
    border-radius: 999px;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    font-variant-numeric: tabular-nums;
    font-size: 10.5px;
    color: var(--text-secondary);
  }
  .at-greeting {
    margin: 0;
    font-size: 27px;
    font-weight: 800;
    letter-spacing: -0.035em;
    line-height: 1.1;
    color: var(--text-primary);
  }
  .at-greeting em {
    font-style: normal;
    color: var(--text-muted);
    font-weight: 500;
  }
  .at-capsule {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    padding: 4px;
    border-radius: 999px;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    box-shadow: var(--shadow-xs);
  }
  .at-capsule a {
    padding: 6.5px 13px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    color: var(--text-secondary);
    text-decoration: none;
    white-space: nowrap;
    transition: background 0.14s ease, color 0.14s ease;
  }
  .at-capsule a:hover {
    background: var(--bg-subtle);
    color: var(--text-primary);
    opacity: 1;
  }
  .at-capsule a.cta {
    background: var(--text-primary);
    color: var(--bg-surface) !important;
  }
  .at-capsule a.cta:hover {
    opacity: 0.88;
  }

  /* ---- 2. Revenue Instrument Card (Flagship Centerpiece) ---- */
  .at-instrument {
    padding: 22px 24px 18px;
    background-image:
      radial-gradient(circle at 100% 0%, color-mix(in srgb, var(--primary) 11%, transparent) 0%, transparent 45%),
      linear-gradient(to right, color-mix(in srgb, var(--border) 38%, transparent) 1px, transparent 1px),
      linear-gradient(to bottom, color-mix(in srgb, var(--border) 38%, transparent) 1px, transparent 1px);
    background-size: 100% 100%, 44px 44px, 44px 44px;
  }
  html[data-theme="dark"] .at-instrument {
    background-image:
      radial-gradient(circle at 98% 0%, color-mix(in srgb, var(--primary) 18%, transparent) 0%, transparent 42%),
      linear-gradient(to right, rgba(255, 255, 255, 0.028) 1px, transparent 1px),
      linear-gradient(to bottom, rgba(255, 255, 255, 0.028) 1px, transparent 1px);
  }
  .at-inst-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 16px;
  }
  .at-hero-money {
    font-size: clamp(30px, 3.6vw, 44px);
    font-weight: 800;
    line-height: 1.02;
    letter-spacing: -0.045em;
    color: var(--text-primary);
    font-variant-numeric: tabular-nums;
    margin: 5px 0 0;
  }
  .at-delta-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 8px;
    font-size: 12px;
    color: var(--text-muted);
  }
  .at-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 2.5px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
  }
  .at-tag.ok { background: var(--success-soft); color: var(--success-text); }
  .at-tag.info { background: var(--info-soft); color: var(--info-text); }
  .at-tag.warn { background: var(--warning-soft); color: var(--warning-text); }
  .at-tag.bad { background: var(--danger-soft); color: var(--danger-text); }
  .at-tag.muted { background: var(--bg-canvas); border: 1px solid var(--border); color: var(--text-secondary); }

  /* Live Selected Month Readout Box */
  .at-readout {
    text-align: right;
    padding: 10px 14px;
    border-radius: 13px;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    min-width: 158px;
    box-shadow: var(--shadow-xs);
  }
  .at-readout-val {
    font-size: 17px;
    font-weight: 800;
    color: var(--text-primary);
    font-variant-numeric: tabular-nums;
    margin-top: 2px;
  }
  .at-readout-sub {
    font-size: 11px;
    color: var(--text-muted);
    margin-top: 1px;
  }

  /* Precision Hybrid Chart (Neutral Spline + Interactive Month Columns) */
  .at-chart-box {
    position: relative;
    height: 156px;
    margin-top: 4px;
  }
  .at-chart-svg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    overflow: visible;
  }
  .at-chart-cols {
    position: relative;
    z-index: 2;
    display: grid;
    height: 100%;
    gap: 8px;
    padding: 0 2px;
  }
  .at-month-btn {
    border: 0;
    background: transparent;
    padding: 0;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-end;
    height: 100%;
    border-radius: 10px;
    transition: background 0.14s ease;
  }
  .at-month-btn:hover,
  .at-month-btn.active {
    background: color-mix(in srgb, var(--text-primary) 5%, transparent);
  }
  .at-bar-ghost {
    position: relative;
    width: 100%;
    max-width: 34px;
    border-radius: 6px 6px 0 0;
    background: color-mix(in srgb, var(--text-primary) 12%, transparent);
    border-top: 1.5px solid color-mix(in srgb, var(--text-primary) 28%, transparent);
    transition: background 0.18s ease, border-color 0.18s ease;
  }
  .at-node-dot {
    position: absolute;
    left: 50%;
    transform: translate(-50%, 50%);
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: var(--bg-surface);
    border: 2px solid var(--border-strong);
    z-index: 3;
    pointer-events: none;
    transition: transform 0.15s ease, border-color 0.15s ease;
  }
  .at-node-dot.has-val {
    width: 10px;
    height: 10px;
    border-color: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
  }
  .at-month-btn:hover .at-node-dot,
  .at-month-btn.active .at-node-dot {
    transform: translate(-50%, 50%) scale(1.22);
    border-color: var(--primary);
  }
  .at-month-btn.active .at-bar-ghost,
  .at-month-btn:hover .at-bar-ghost {
    background: color-mix(in srgb, var(--primary) 26%, transparent);
    border-top-color: var(--primary);
  }
  .at-bar-ghost.zero {
    height: 3px !important;
    background: var(--border);
    border-top: 0;
    border-radius: 999px;
  }
  .at-chart-axis {
    display: grid;
    gap: 8px;
    padding: 8px 2px 0;
    border-top: 1px solid var(--border);
    text-align: center;
    font-size: 11px;
    font-weight: 700;
    color: var(--text-muted);
  }
  .at-chart-axis span.active {
    color: var(--text-primary);
  }

  /* Integrated 4-Slot Ratio Ledger inside Bottom of Instrument */
  .at-ratios {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    margin-top: 16px;
    border-top: 1px solid var(--border);
    padding-top: 14px;
    gap: 12px;
  }
  .at-ratio {
    padding-right: 12px;
    border-right: 1px solid var(--border);
    min-width: 0;
  }
  .at-ratio:last-child { border-right: 0; padding-right: 0; }
  .at-ratio-val {
    font-size: 19px;
    font-weight: 800;
    color: var(--text-primary);
    font-variant-numeric: tabular-nums;
    margin-top: 3px;
    line-height: 1.15;
  }
  .at-ratio-sub {
    font-size: 11px;
    color: var(--text-muted);
    margin-top: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  /* ---- 3. Stepped Funnel Telemetry ---- */
  .at-card-head {
    padding: 14px 20px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
  }
  .at-card-title {
    margin: 0;
    font-size: 13.5px;
    font-weight: 800;
    letter-spacing: -0.015em;
    color: var(--text-primary);
  }
  .at-funnel-body {
    padding: 16px 20px 18px;
  }
  .at-ribbon {
    display: flex;
    height: 10px;
    border-radius: 999px;
    overflow: hidden;
    background: var(--bg-subtle);
    gap: 2px;
    padding: 1.5px;
    margin-bottom: 14px;
  }
  .at-ribbon-seg {
    height: 100%;
    border-radius: 999px;
    min-width: 8px;
    transition: opacity 0.16s ease;
  }
  .at-funnel-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(132px, 1fr));
    gap: 9px;
  }
  .at-stage-tile {
    padding: 11px 12px;
    border-radius: 13px;
    background: var(--bg-canvas);
    border: 1px solid var(--border);
    position: relative;
    transition: border-color 0.15s ease, transform 0.15s ease;
  }
  .at-stage-tile:hover {
    border-color: var(--sc, var(--border-strong));
    transform: translateY(-1px);
  }
  .at-stage-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    color: var(--text-secondary);
  }
  .at-stage-amt {
    font-size: 15px;
    font-weight: 800;
    color: var(--text-primary);
    font-variant-numeric: tabular-nums;
    margin-top: 6px;
  }
  .at-stage-meta {
    display: flex;
    justify-content: space-between;
    font-size: 10.5px;
    color: var(--text-muted);
    margin-top: 3px;
  }
  .at-stage-bar {
    height: 3.5px;
    border-radius: 999px;
    background: var(--bg-subtle);
    margin-top: 7px;
    overflow: hidden;
  }
  .at-stage-bar i {
    display: block;
    height: 100%;
    border-radius: 999px;
    background: var(--sc, var(--primary));
  }

  /* ---- 4. Split Bottom inside Main: Roster + Quotas/Sources ---- */
  .at-main-split {
    display: grid;
    grid-template-columns: 1.25fr 1fr;
    gap: 16px;
  }
  .at-roster {
    padding: 8px 20px 14px;
  }
  .at-rep {
    display: grid;
    grid-template-columns: 26px minmax(130px, 1.4fr) minmax(70px, 0.9fr) 48px 82px;
    align-items: center;
    gap: 10px;
    padding: 10px 0;
    border-bottom: 1px solid var(--border);
  }
  .at-rep:last-child { border-bottom: 0; }
  .at-rank {
    font-size: 11px;
    font-weight: 800;
    color: var(--text-muted);
    font-variant-numeric: tabular-nums;
  }
  .at-rank.top { color: var(--text-primary); }
  .at-rep-id { display: flex; align-items: center; gap: 9px; min-width: 0; }
  .at-rep-name {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-primary);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .at-rep-role { font-size: 10.5px; color: var(--text-muted); }

  /* Micro dot-matrix meter (5 dots) */
  .at-dots { display: inline-flex; gap: 3px; align-items: center; }
  .at-dots i {
    width: 7px;
    height: 7px;
    border-radius: 2px;
    background: var(--bg-subtle);
    border: 1px solid var(--border);
  }
  .at-dots i.on {
    background: #10b981;
    border-color: #10b981;
  }
  .at-rep-rev {
    font-size: 12.5px;
    font-weight: 800;
    color: var(--text-primary);
    text-align: right;
    font-variant-numeric: tabular-nums;
  }

  /* ---- 5. Sticky Executive Right Rail ---- */
  .at-dial-card {
    padding: 18px 18px 16px;
  }
  /* ---- Precision 220° Segmented Chronograph Outcome Dial ---- */
  .at-dial-card {
    padding: 18px 18px 16px;
    background:
      radial-gradient(circle at 50% 42%, rgba(16, 185, 129, 0.1) 0%, transparent 56%),
      var(--bg-surface);
  }
  .at-dial-wrap {
    position: relative;
    display: grid;
    place-items: center;
    margin: 2px 0 6px;
  }
  .at-dial-svg {
    width: 100%;
    max-width: 246px;
    height: auto;
    display: block;
    overflow: visible;
  }
  .at-tick {
    transition: opacity 0.2s ease, stroke-width 0.2s ease, filter 0.2s ease;
    cursor: pointer;
  }
  .at-dial-svg.focus .at-tick { opacity: 0.16; }
  .at-dial-svg.focus .at-tick.hot { opacity: 1; stroke-width: 5.5; }
  .at-dial-center {
    position: absolute;
    left: 50%;
    top: 56%;
    transform: translate(-50%, -50%);
    text-align: center;
    pointer-events: none;
    width: 148px;
  }
  .at-dial-kicker {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 9.5px;
    font-weight: 800;
    letter-spacing: 0.09em;
    text-transform: uppercase;
    background: var(--bg-canvas);
    border: 1px solid var(--border);
    color: var(--text-muted);
    margin-bottom: 4px;
  }
  .at-dial-big {
    font-size: 31px;
    font-weight: 800;
    letter-spacing: -0.04em;
    line-height: 1.05;
    color: var(--text-primary);
    font-variant-numeric: tabular-nums;
  }
  .at-dial-sub {
    font-size: 11px;
    font-weight: 600;
    color: var(--text-muted);
    margin-top: 4px;
    white-space: nowrap;
  }

  .at-tri {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
  }
  .at-tri-btn {
    position: relative;
    overflow: hidden;
    border: 1px solid var(--border);
    background: var(--bg-canvas);
    border-radius: 13px;
    padding: 10px 8px 11px;
    text-align: center;
    font-family: inherit;
    cursor: pointer;
    transition: border-color 0.16s ease, transform 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
  }
  .at-tri-btn:hover,
  .at-tri-btn.active {
    border-color: var(--tc, var(--border-strong));
    background: var(--bg-surface);
    transform: translateY(-2px);
    box-shadow: 0 8px 18px -10px var(--tc, rgba(16, 185, 129, 0.45));
  }
  .at-tri-lbl {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--text-muted);
  }
  .at-tri-num {
    font-size: 18px;
    font-weight: 800;
    color: var(--text-primary);
    font-variant-numeric: tabular-nums;
    line-height: 1.15;
    margin-top: 3px;
  }
  .at-tri-amt {
    font-size: 10.5px;
    font-weight: 700;
    color: var(--text-secondary);
    font-variant-numeric: tabular-nums;
    margin-top: 2px;
  }
  .at-tri-bar {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 3px;
    background: var(--bg-subtle);
  }
  .at-tri-bar i {
    display: block;
    height: 100%;
    background: var(--tc, #10b981);
  }

  /* Segmented Rail Switcher */
  .at-seg-tabs {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 3px;
    padding: 3px;
    border-radius: 11px;
    background: var(--bg-canvas);
    border: 1px solid var(--border);
  }
  .at-seg-tabs.two {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  .at-seg-btn {
    border: 0;
    background: transparent;
    padding: 6px 6px;
    border-radius: 8px;
    font-family: inherit;
    font-size: 11.5px;
    font-weight: 700;
    color: var(--text-muted);
    cursor: pointer;
    transition: all 0.14s ease;
  }
  .at-seg-btn.active {
    background: var(--bg-surface);
    color: var(--text-primary);
    box-shadow: var(--shadow-xs);
  }
  .at-pane { display: none; }
  .at-pane.active { display: block; }

  .at-feed-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 9.5px 0;
    border-bottom: 1px solid var(--border);
    font-size: 12px;
  }
  .at-feed-row:last-child { border-bottom: 0; padding-bottom: 0; }
  .at-feed-main { min-width: 0; flex: 1; }
  .at-feed-title {
    font-weight: 700;
    color: var(--text-primary);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .at-feed-sub {
    font-size: 11px;
    color: var(--text-muted);
    margin-top: 1.5px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  /* Timeline line inside Activity pane */
  .at-tl-row {
    display: flex;
    gap: 10px;
    padding-bottom: 11px;
    position: relative;
  }
  .at-tl-row:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 3.5px;
    top: 13px;
    bottom: 0;
    width: 1px;
    background: var(--border-strong);
  }
  .at-tl-row:last-child { padding-bottom: 0; }

  /* Admin System Health Micro-Card */
  .at-sys-card {
    padding: 14px 16px;
    background:
      radial-gradient(circle at 100% 100%, rgba(16, 185, 129, 0.14) 0%, transparent 55%),
      var(--bg-surface);
  }
  .at-sys-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin: 10px 0 11px;
  }
  .at-sys-item {
    padding: 8px 10px;
    border-radius: 10px;
    background: var(--bg-canvas);
    border: 1px solid var(--border);
  }
  .at-sys-links {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
  }
  .at-sys-links a {
    flex: 1;
    text-align: center;
    padding: 6px 8px;
    border-radius: 9px;
    font-size: 11.5px;
    font-weight: 700;
    background: var(--bg-canvas);
    border: 1px solid var(--border);
    color: var(--text-primary);
    text-decoration: none;
    transition: border-color 0.14s ease, background 0.14s ease;
  }
  .at-sys-links a:hover {
    border-color: var(--border-strong);
    background: var(--bg-subtle);
    opacity: 1;
  }

  /* Compact Quotas / Lead Sources list */
  .at-prog-item {
    padding: 8px 0;
    border-bottom: 1px solid var(--border);
  }
  .at-prog-item:last-child { border-bottom: 0; padding-bottom: 0; }
  .at-prog-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 12px;
    margin-bottom: 5px;
  }
  .at-prog-track {
    height: 6px;
    border-radius: 999px;
    background: var(--bg-subtle);
    overflow: hidden;
  }
  .at-prog-fill {
    height: 100%;
    border-radius: 999px;
  }

  @media (max-width: 1240px) {
    .at { grid-template-columns: 1fr; }
    .at-rail { position: static; grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 960px) {
    .at-main-split, .at-rail { grid-template-columns: 1fr; }
    .at-ratios { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .at-ratio:nth-child(2) { border-right: 0; }
  }
  @media (max-width: 600px) {
    .at-ratios { grid-template-columns: 1fr; }
    .at-ratio { border-right: 0; padding-right: 0; border-bottom: 1px solid var(--border); padding-bottom: 10px; }
    .at-ratio:last-child { border-bottom: 0; padding-bottom: 0; }
    .at-rep { grid-template-columns: 22px 1fr auto; }
    .at-hide-sm { display: none; }
    .at-readout { text-align: left; width: 100%; }
  }
</style>
@endsection

@section('content')
  @php
    $role         = $user['role'] ?? 'member';
    $isAdmin      = ($role === 'admin');
    $firstName    = explode(' ', (string)$user['name'])[0];
    $trend        = array_values($revenueTrend ?? []);
    $revVals      = array_map(fn($pt) => (float)($pt['revenue'] ?? 0), $trend);
    $maxRev       = max(1, !empty($revVals) ? max($revVals) : 1);
    $total6mRev   = array_sum($revVals);
    $lastPt       = !empty($trend) ? $trend[count($trend) - 1] : null;

    $wl           = $winLoss ?? ['won' => ['cnt'=>0,'val'=>0], 'open' => ['cnt'=>0,'val'=>0], 'lost' => ['cnt'=>0,'val'=>0], 'win_rate' => 0, 'total_cnt' => 0];
    $wonCount     = (int)($kpis['won_deals'] ?? 0);
    $openCount    = (int)($kpis['open_deals'] ?? 0);
    $overdueCount = (int)($kpis['overdue_tasks'] ?? 0);
    $avgDealVal   = $wonCount > 0 ? ((float)$kpis['won_value'] / $wonCount) : 0;

    $stages       = array_values($pipelineBreakdown ?? []);
    $stageVals    = array_map(fn($s) => (float)($s['stage_value'] ?? 0), $stages);
    $totalPipe    = max(1, array_sum($stageVals));
    $stageSumRaw  = array_sum($stageVals);

    $team         = array_values($teamPerformance ?? []);
    $maxRepRev    = max(1, !empty($team) ? max(array_map(fn($m) => (float)($m['won_revenue'] ?? 0), $team)) : 1);
    $sources      = array_values($leadSources ?? []);
    $maxSrcLeads  = max(1, !empty($sources) ? max(array_map(fn($s) => (int)($s['total_leads'] ?? 0), $sources)) : 1);
    $targets      = array_values($salesTargets ?? []);
    $admUsers     = $allUsers ?? [];
    $admActive    = count(array_filter($admUsers, fn($u) => !empty($u['is_active'])));
    $admMgr       = count(array_filter($admUsers, fn($u) => ($u['role'] ?? '') === 'manager'));
    $admStaff     = count(array_filter($admUsers, fn($u) => ($u['role'] ?? '') === 'member'));
    $backupsList  = $backups ?? [];
    $latestBackup = $backupsList[0] ?? null;
    $secLogs      = $securityLogs ?? [];

    // 220° Precision Segmented Chronograph Gauge (40 ticks)
    $wonCnt  = (int)$wl['won']['cnt'];
    $openCnt = (int)$wl['open']['cnt'];
    $lostCnt = (int)$wl['lost']['cnt'];
    $rawCnt  = $wonCnt + $openCnt + $lostCnt;
    $totalTracked = max(1, $rawCnt);
    $nTicks = 40;
    $wonTicks  = $rawCnt > 0 ? (int)round(($wonCnt / $totalTracked) * $nTicks) : 0;
    $openTicks = $rawCnt > 0 ? (int)round(($openCnt / $totalTracked) * $nTicks) : 0;
    if ($wonCnt > 0 && $wonTicks === 0) { $wonTicks = 1; }
    if ($openCnt > 0 && $openTicks === 0) { $openTicks = 1; }
    $lostTicks = $rawCnt > 0 ? max(0, $nTicks - $wonTicks - $openTicks) : 0;
    if ($lostCnt === 0) { $lostTicks = 0; }
    if ($lostCnt > 0 && $lostTicks === 0) { $lostTicks = 1; }

    $tickData = [];
    $cx = 120; $cy = 122; $rOut = 98;
    for ($t = 0; $t < $nTicks; $t++) {
        $deg = 160 + ($t / ($nTicks - 1)) * 220;
        $rad = deg2rad($deg);
        $isMajor = ($t % 5 === 0);
        $rIn = $isMajor ? 77 : 83;
        $seg = 'empty';
        $col = 'var(--border-strong)';
        if ($t < $wonTicks) {
            $seg = 'won'; $col = '#10b981';
        } elseif ($t < $wonTicks + $openTicks) {
            $seg = 'open'; $col = '#0ea5e9';
        } elseif ($t < $wonTicks + $openTicks + $lostTicks) {
            $seg = 'lost'; $col = '#f43f5e';
        }
        $tickData[] = [
            'x1' => round($cx + $rIn * cos($rad), 2),
            'y1' => round($cy + $rIn * sin($rad), 2),
            'x2' => round($cx + $rOut * cos($rad), 2),
            'y2' => round($cy + $rOut * sin($rad), 2),
            'w'  => $isMajor ? 4.4 : 3.4,
            'seg' => $seg,
            'col' => $col,
        ];
    }
    $wonPctShare  = $rawCnt > 0 ? round(($wonCnt / $totalTracked) * 100) : 0;
    $openPctShare = $rawCnt > 0 ? round(($openCnt / $totalTracked) * 100) : 0;
    $lostPctShare = $rawCnt > 0 ? round(($lostCnt / $totalTracked) * 100) : 0;
    $shortFmt = function (float $v): string {
        if ($v >= 1000000) return '$' . number_format($v / 1000000, 1) . 'M';
        if ($v >= 1000)    return '$' . number_format($v / 1000, 1) . 'k';
        return '$' . number_format($v, 0);
    };

    // Smooth SVG Spline overlaid on hybrid columns
    $sW = 600; $sH = 156; $padX = 48; $padTop = 18; $padBot = 4;
    $nPts = count($trend);
    $coords = [];
    foreach ($trend as $i => $pt) {
        $x = $nPts > 1 ? ($i + 0.5) * ($sW / $nPts) : ($sW / 2);
        $v = (float)($pt['revenue'] ?? 0);
        $y = $sH - $padBot - ($v / $maxRev) * ($sH - $padTop - $padBot);
        $coords[] = ['x' => round($x, 1), 'y' => round($y, 1), 'rev' => $v];
    }
    $lineD = ''; $areaD = '';
    if (!empty($coords)) {
        $lineD = 'M ' . $coords[0]['x'] . ' ' . $coords[0]['y'];
        for ($i = 1; $i < count($coords); $i++) {
            $a = $coords[$i - 1]; $b = $coords[$i];
            $cx = round(($a['x'] + $b['x']) / 2, 1);
            $lineD .= " C {$cx} {$a['y']}, {$cx} {$b['y']}, {$b['x']} {$b['y']}";
        }
        $lastC = end($coords);
        $areaD = $lineD . " L {$lastC['x']} {$sH} L {$coords[0]['x']} {$sH} Z";
    }
  @endphp

  <div class="at">
    <!-- ==================== LEFT PRIMARY STAGE ==================== -->
    <div class="at-main">
      <!-- 1. Editorial Identity Header -->
      <header class="at-head">
        <div>
          <div class="at-kicker">
            <span class="at-live-dot"></span>
            <span>{{ role_label($role) }}</span>
            <span>&middot;</span>
            <span>{{ date('D, M j') }}</span>
            <span class="at-clock" id="atClock">{{ date('g:i A') }}</span>
          </div>
          <h2 class="at-greeting">{{ $firstName }}, <em>here is your pulse.</em></h2>
        </div>
        <nav class="at-capsule" aria-label="Primary actions">
          <a href="{{ route_url('leads/create') }}">+ Lead</a>
          <a href="{{ route_url('deals/create') }}" class="cta">+ New Deal</a>
          <a href="{{ route_url('deals') }}">Kanban</a>
          <a href="{{ route_url('reports') }}">Reports</a>
        </nav>
      </header>

      <!-- 2. Revenue Instrument Centerpiece -->
      <section class="at-card at-instrument">
        <div class="at-inst-top">
          <div>
            <div class="at-label">Closed Won Revenue &middot; Organization</div>
            <div class="at-hero-money">{{ format_money($kpis['won_value']) }}</div>
            <div class="at-delta-row">
              <span class="at-tag ok">{{ $wl['win_rate'] }}% win rate</span>
              <span>{{ $wonCount }} {{ $wonCount === 1 ? 'deal' : 'deals' }} closed</span>
              <span>&middot;</span>
              <span>6-mo total: <strong style="color:var(--text-primary);">{{ format_money($total6mRev) }}</strong></span>
            </div>
          </div>

          <div class="at-readout" aria-live="polite">
            <div class="at-label" id="atReadMonth">{{ $lastPt ? strtoupper($lastPt['label']) : 'MONTH' }}</div>
            <div class="at-readout-val" id="atReadVal">{{ $lastPt ? format_money($lastPt['revenue']) : '$0.00' }}</div>
            <div class="at-readout-sub" id="atReadCnt">
              @if ($lastPt)
                {{ (int)$lastPt['deal_count'] }} {{ (int)$lastPt['deal_count'] === 1 ? 'deal' : 'deals' }} closed
              @else
                No deals yet
              @endif
            </div>
          </div>
        </div>

        <!-- Hybrid Column + Neutral Spline Chart -->
        <div class="at-chart-box">
          <svg class="at-chart-svg" viewBox="0 0 {{ $sW }} {{ $sH }}" preserveAspectRatio="none" aria-hidden="true">
            <defs>
              <linearGradient id="atAreaGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" style="stop-color:var(--text-primary);stop-opacity:0.12;"/>
                <stop offset="100%" style="stop-color:var(--text-primary);stop-opacity:0;"/>
              </linearGradient>
            </defs>
            <line x1="0" y1="24" x2="{{ $sW }}" y2="24" stroke="var(--border)" stroke-dasharray="3 6" stroke-width="1"/>
            <line x1="0" y1="84" x2="{{ $sW }}" y2="84" stroke="var(--border)" stroke-dasharray="3 6" stroke-width="1"/>
            @if ($areaD !== '')
              <path d="{{ $areaD }}" fill="url(#atAreaGrad)"/>
              <path d="{{ $lineD }}" fill="none" stroke="var(--text-primary)" stroke-width="2" stroke-opacity="0.68" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
            @endif
          </svg>
          <div class="at-chart-cols" style="grid-template-columns:repeat({{ max(1, count($trend)) }}, minmax(0, 1fr));">
            @foreach ($trend as $idx => $pt)
              @php
                $rv = (float)($pt['revenue'] ?? 0);
                $isZero = $rv <= 0;
                $barPct = $isZero ? 2 : max(10, round(($rv / $maxRev) * 86));
                $dotBot = round(((($sH - $padBot - ($rv / $maxRev) * ($sH - $padTop - $padBot)) / $sH) * 100), 2);
                $dotBottomPct = round(100 - $dotBot, 2);
                $cnt = (int)($pt['deal_count'] ?? 0);
                $word = $cnt === 1 ? 'deal' : 'deals';
              @endphp
              <button type="button"
                class="at-month-btn {{ $idx === count($trend) - 1 ? 'active' : '' }}"
                data-at-month="{{ strtoupper($pt['label']) }}"
                data-at-val="{{ format_money($rv) }}"
                data-at-cnt="{{ $cnt }} {{ $word }} closed"
                aria-label="{{ $pt['label'] }} {{ format_money($rv) }}"
                style="position:relative;">
                <span class="at-node-dot {{ $isZero ? '' : 'has-val' }}" style="bottom:{{ $dotBottomPct }}%;"></span>
                <div class="at-bar-ghost {{ $isZero ? 'zero' : '' }}" style="height:{{ $barPct }}%;"></div>
              </button>
            @endforeach
          </div>
        </div>
        <div class="at-chart-axis" style="grid-template-columns:repeat({{ max(1, count($trend)) }}, minmax(0, 1fr));">
          @foreach ($trend as $idx => $pt)
            <span class="{{ $idx === count($trend) - 1 ? 'active' : '' }}">{{ $pt['label'] }}</span>
          @endforeach
        </div>

        <!-- Integrated 4-Column Ratio Ledger -->
        <div class="at-ratios">
          <div class="at-ratio">
            <div class="at-label">Open Pipeline</div>
            <div class="at-ratio-val">{{ format_money($kpis['pipeline_value']) }}</div>
            <div class="at-ratio-sub">{{ $openCount }} active {{ $openCount === 1 ? 'deal' : 'deals' }}</div>
          </div>
          <div class="at-ratio">
            <div class="at-label">Avg Deal Won</div>
            <div class="at-ratio-val">{{ format_money($avgDealVal) }}</div>
            <div class="at-ratio-sub">Per closed deal</div>
          </div>
          <div class="at-ratio">
            <div class="at-label">Active Leads</div>
            <div class="at-ratio-val">{{ (int)$kpis['active_leads'] }}</div>
            <div class="at-ratio-sub">{{ (int)$kpis['total_contacts'] }} contacts</div>
          </div>
          <div class="at-ratio">
            <div class="at-label">Overdue Tasks</div>
            <div class="at-ratio-val" style="color:{{ $overdueCount > 0 ? 'var(--danger)' : 'var(--text-primary)' }};">{{ $overdueCount }}</div>
            <div class="at-ratio-sub">{{ $overdueCount > 0 ? 'Needs follow-up' : 'All clear today' }}</div>
          </div>
        </div>
      </section>

      <!-- 3. Pipeline Stage Telemetry -->
      <section class="at-card">
        <div class="at-card-head">
          <div>
            <h3 class="at-card-title">Pipeline Stage Telemetry</h3>
            <span style="font-size:11.5px;color:var(--text-muted);">Live value distribution &middot; <strong>{{ format_money($stageSumRaw) }}</strong> across {{ count($stages) }} stages</span>
          </div>
          <a href="{{ route_url('deals') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">Open Board</a>
        </div>
        <div class="at-funnel-body">
          @if (!empty($stages))
            <div class="at-ribbon" aria-label="Stage mix ribbon">
              @foreach ($stages as $s)
                @php $w = ((float)$s['stage_value'] / $totalPipe) * 100; @endphp
                @if ($w > 0)
                  <div class="at-ribbon-seg" style="width:{{ round($w, 2) }}%;background:{{ $s['color'] }};" title="{{ $s['name'] }}: {{ format_money($s['stage_value']) }} ({{ round($w) }}%)"></div>
                @endif
              @endforeach
            </div>
            <div class="at-funnel-grid">
              @foreach ($stages as $s)
                @php
                  $sv = (float)($s['stage_value'] ?? 0);
                  $share = $stageSumRaw > 0 ? round(($sv / $totalPipe) * 100) : 0;
                @endphp
                <div class="at-stage-tile" style="--sc:{{ $s['color'] }};">
                  <div class="at-stage-top">
                    <span style="display:inline-flex;align-items:center;gap:6px;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                      <span class="at-dot" style="background:{{ $s['color'] }};"></span>
                      {{ $s['name'] }}
                    </span>
                    <span style="font-variant-numeric:tabular-nums;color:var(--text-muted);">{{ $share }}%</span>
                  </div>
                  <div class="at-stage-amt">{{ format_money($sv) }}</div>
                  <div class="at-stage-meta">
                    <span>{{ (int)$s['deal_count'] }} {{ (int)$s['deal_count'] === 1 ? 'deal' : 'deals' }}</span>
                    <span>{{ $sv > 0 ? 'Active' : 'Empty' }}</span>
                  </div>
                  <div class="at-stage-bar"><i style="width:{{ $sv > 0 ? max(8, $share) : 0 }}%;"></i></div>
                </div>
              @endforeach
            </div>
          @else
            <p style="color:var(--text-muted);margin:0;">No pipeline stages configured yet.</p>
          @endif
        </div>
      </section>

      <!-- 4. Split Row: Performance Roster + Sources/Quotas Switcher -->
      <div class="at-main-split">
        <section class="at-card">
          <div class="at-card-head">
            <h3 class="at-card-title">{{ $isAdmin ? 'Organization Roster' : 'Team Roster' }}</h3>
            <a href="{{ route_url($isAdmin ? 'admin/users' : 'reports') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">{{ $isAdmin ? 'All Users' : 'Report' }}</a>
          </div>
          <div class="at-roster">
            @if (!empty($team))
              @foreach (array_slice($team, 0, 5) as $i => $rep)
                @php
                  $rank = $i + 1;
                  $litDots = (int)round(((float)$rep['won_revenue'] / $maxRepRev) * 5);
                  if ((float)$rep['won_revenue'] > 0 && $litDots < 1) { $litDots = 1; }
                @endphp
                <div class="at-rep">
                  <span class="at-rank {{ $rank <= 2 ? 'top' : '' }}">0{{ $rank }}</span>
                  <div class="at-rep-id">
                    <span class="mini-avatar" style="width:28px;height:28px;font-size:10px;">{{ strtoupper(substr($rep['name'], 0, 2)) }}</span>
                    <div style="min-width:0;">
                      <div class="at-rep-name">{{ $rep['name'] }}</div>
                      <div class="at-rep-role">{{ ucfirst($rep['role']) }}</div>
                    </div>
                  </div>
                  <div class="at-hide-sm">
                    <span class="at-dots" title="Revenue score {{ $litDots }}/5">
                      @for ($d = 1; $d <= 5; $d++)
                        <i class="{{ $d <= $litDots ? 'on' : '' }}"></i>
                      @endfor
                    </span>
                  </div>
                  <span class="at-hide-sm" style="font-size:11px;color:var(--text-muted);text-align:center;font-weight:700;">{{ (int)$rep['won_deals'] }}w</span>
                  <div class="at-rep-rev">{{ format_money($rep['won_revenue']) }}</div>
                </div>
              @endforeach
            @else
              <p style="color:var(--text-muted);margin:12px 0;">No active users yet.</p>
            @endif
          </div>
        </section>

        <section class="at-card" data-at-tabs>
          <div class="at-card-head">
            <div class="at-seg-tabs {{ $isAdmin ? 'two' : '' }}" style="width:auto;min-width:190px;">
              @if ($isAdmin)
                <button type="button" class="at-seg-btn active" data-at-pane="atSrcPane">Sources</button>
                <button type="button" class="at-seg-btn" data-at-pane="atQuotaPane">Quotas</button>
              @else
                <button type="button" class="at-seg-btn active" data-at-pane="atQuotaPane">Quotas</button>
              @endif
            </div>
            <a href="{{ route_url('reports') }}" style="font-size:11.5px;font-weight:700;">Analytics</a>
          </div>
          <div style="padding:12px 18px 16px;">
            @if ($isAdmin)
              <div class="at-pane active" id="atSrcPane">
                @if (!empty($sources))
                  @foreach (array_slice($sources, 0, 5) as $src)
                    @php
                      $tot = (int)($src['total_leads'] ?? 0);
                      $conv = (int)($src['converted_leads'] ?? 0);
                      $rate = $tot > 0 ? round(($conv / $tot) * 100) : 0;
                      $bar = min(100, round(($tot / $maxSrcLeads) * 100));
                    @endphp
                    <div class="at-prog-item">
                      <div class="at-prog-top">
                        <span style="display:inline-flex;align-items:center;gap:6px;font-weight:700;">
                          <span class="at-dot" style="background:{{ $src['color'] }};"></span>
                          {{ $src['source_name'] }}
                        </span>
                        <span style="font-size:11px;color:var(--text-muted);font-variant-numeric:tabular-nums;"><strong>{{ $tot }}</strong> &middot; {{ $rate }}%</span>
                      </div>
                      <div class="at-prog-track"><div class="at-prog-fill" style="width:{{ $bar }}%;background:{{ $src['color'] }};"></div></div>
                    </div>
                  @endforeach
                @else
                  <p style="color:var(--text-muted);margin:6px 0;font-size:12.5px;">No lead source records yet.</p>
                @endif
              </div>
            @endif

            <div class="at-pane {{ $isAdmin ? '' : 'active' }}" id="atQuotaPane">
              @if (!empty($targets))
                @foreach ($targets as $st)
                  @php $qPct = min(100, (float)($st['attainment_pct'] ?? 0)); @endphp
                  <div class="at-prog-item">
                    <div class="at-prog-top">
                      <strong>{{ $st['name'] }}</strong>
                      <span style="font-size:11px;font-variant-numeric:tabular-nums;">{{ format_money($st['achieved_amount']) }} / {{ format_money($st['target_amount']) }}</span>
                    </div>
                    <div class="at-prog-track"><div class="at-prog-fill" style="width:{{ $qPct }}%;background:#10b981;"></div></div>
                  </div>
                @endforeach
              @else
                <p style="color:var(--text-muted);margin:6px 0;font-size:12.5px;">No monthly targets set for {{ date('M Y') }}.</p>
              @endif
            </div>
          </div>
        </section>
      </div>
    </div>

    <!-- ==================== RIGHT STICKY EXECUTIVE RAIL ==================== -->
    <aside class="at-rail">
      <!-- A. Precision 220° Segmented Chronograph Outcome Gauge -->
      <div class="at-card at-dial-card">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
          <span class="at-label">Outcome Instrument</span>
          <span class="at-tag muted">{{ $rawCnt }} tracked</span>
        </div>
        <div class="at-dial-wrap">
          <svg class="at-dial-svg" id="atDialSvg" viewBox="0 0 240 166" aria-label="Deal outcome gauge">
            <!-- Subtle inner guide arc -->
            <path d="M 55.2 145.6 A 69 69 0 1 1 184.8 145.6" fill="none" stroke="var(--border)" stroke-width="1" stroke-dasharray="2 5"/>
            <path d="M 48.6 148.0 A 76 76 0 1 1 191.4 148.0" fill="none" stroke="var(--bg-subtle)" stroke-width="1.5"/>
            @foreach ($tickData as $tk)
              <line class="at-tick" data-seg="{{ $tk['seg'] }}"
                x1="{{ $tk['x1'] }}" y1="{{ $tk['y1'] }}"
                x2="{{ $tk['x2'] }}" y2="{{ $tk['y2'] }}"
                stroke="{{ $tk['col'] }}" stroke-width="{{ $tk['w'] }}"
                stroke-linecap="round"/>
            @endforeach
            <!-- Tiny baseline end caps -->
            <circle cx="28" cy="155" r="2.2" fill="var(--border-strong)"/>
            <circle cx="212" cy="155" r="2.2" fill="var(--border-strong)"/>
          </svg>
          <div class="at-dial-center"
            id="atDialCenter"
            data-def-kicker="WIN RATE"
            data-def-big="{{ $wl['win_rate'] }}%"
            data-def-sub="{{ $wonCnt }} won &middot; {{ $lostCnt }} lost">
            <span class="at-dial-kicker" id="atDialKicker">WIN RATE</span>
            <div class="at-dial-big" id="atDialBig">{{ $wl['win_rate'] }}%</div>
            <div class="at-dial-sub" id="atDialSub">{{ $wonCnt }} won &middot; {{ $lostCnt }} lost</div>
          </div>
        </div>
        <div class="at-tri">
          <button type="button" class="at-tri-btn" style="--tc:#10b981;"
            data-seg="won"
            data-kicker="CLOSED WON"
            data-big="{{ $shortFmt((float)$wl['won']['val']) }}"
            data-sub="{{ $wonCnt }} of {{ $rawCnt }} ({{ $wonPctShare }}%)">
            <div class="at-tri-lbl"><span class="at-dot" style="background:#10b981;"></span>Won</div>
            <div class="at-tri-num">{{ $wonCnt }}</div>
            <div class="at-tri-amt">{{ $shortFmt((float)$wl['won']['val']) }}</div>
            <div class="at-tri-bar"><i style="width:{{ $wonPctShare }}%;"></i></div>
          </button>

          <button type="button" class="at-tri-btn" style="--tc:#0ea5e9;"
            data-seg="open"
            data-kicker="OPEN PIPELINE"
            data-big="{{ $shortFmt((float)$wl['open']['val']) }}"
            data-sub="{{ $openCnt }} of {{ $rawCnt }} ({{ $openPctShare }}%)">
            <div class="at-tri-lbl"><span class="at-dot" style="background:#0ea5e9;"></span>Open</div>
            <div class="at-tri-num">{{ $openCnt }}</div>
            <div class="at-tri-amt">{{ $shortFmt((float)$wl['open']['val']) }}</div>
            <div class="at-tri-bar"><i style="width:{{ $openPctShare }}%;"></i></div>
          </button>

          <button type="button" class="at-tri-btn" style="--tc:#f43f5e;"
            data-seg="lost"
            data-kicker="CLOSED LOST"
            data-big="{{ $shortFmt((float)$wl['lost']['val']) }}"
            data-sub="{{ $lostCnt }} of {{ $rawCnt }} ({{ $lostPctShare }}%)">
            <div class="at-tri-lbl"><span class="at-dot" style="background:#f43f5e;"></span>Lost</div>
            <div class="at-tri-num">{{ $lostCnt }}</div>
            <div class="at-tri-amt">{{ $shortFmt((float)$wl['lost']['val']) }}</div>
            <div class="at-tri-bar"><i style="width:{{ $lostPctShare }}%;"></i></div>
          </button>
        </div>
      </div>

      <!-- B. Live Action Queue (Upcoming / Overdue Tasks) -->
      <div class="at-card">
        <div class="at-card-head" style="padding:12px 16px;">
          <span class="at-label">Action Queue</span>
          <span class="at-tag {{ $overdueCount > 0 ? 'bad' : 'ok' }}">{{ $overdueCount > 0 ? ($overdueCount . ' overdue') : 'Clear' }}</span>
        </div>
        <div style="padding:10px 16px 14px;">
          @if (!empty($upcomingTasks))
            @foreach (array_slice($upcomingTasks, 0, 4) as $task)
              @php $isLate = strtotime($task['due_date']) < time(); @endphp
              <div class="at-feed-row">
                <div class="at-feed-main">
                  <div class="at-feed-title">{{ $task['title'] }}</div>
                  <div class="at-feed-sub" style="color:{{ $isLate ? 'var(--danger)' : 'var(--text-muted)' }};font-weight:{{ $isLate ? '700' : '400' }};">
                    {{ $isLate ? 'Overdue · ' : '' }}{{ format_datetime($task['due_date']) }}
                  </div>
                </div>
                <form method="POST" action="{{ route_url('tasks/toggle') }}" style="margin:0;">
                  @csrf
                  <input type="hidden" name="id" value="{{ $task['id'] }}">
                  <input type="hidden" name="status" value="completed">
                  <button type="submit" class="btn btn-outline btn-sm" style="border-radius:999px;padding:4px 10px;font-size:11px;">Done</button>
                </form>
              </div>
            @endforeach
          @else
            <p style="color:var(--text-muted);margin:4px 0;font-size:12px;">All caught up. No pending follow-ups.</p>
          @endif
        </div>
      </div>

      <!-- C. Live Control Feed (Leads | Activity | Security) -->
      <div class="at-card" data-at-tabs>
        <div style="padding:12px 14px 8px;border-bottom:1px solid var(--border);">
          <div class="at-seg-tabs {{ $isAdmin ? '' : 'two' }}">
            <button type="button" class="at-seg-btn active" data-at-pane="atFeedLeads">Leads</button>
            <button type="button" class="at-seg-btn" data-at-pane="atFeedAct">Activity</button>
            @if ($isAdmin)
              <button type="button" class="at-seg-btn" data-at-pane="atFeedSec">Security</button>
            @endif
          </div>
        </div>
        <div style="padding:10px 16px 14px;">
          <div class="at-pane active" id="atFeedLeads">
            @if (!empty($recentLeads))
              @foreach ($recentLeads as $lead)
                <div class="at-feed-row">
                  <div class="at-feed-main">
                    <div class="at-feed-title"><a href="{{ route_url('leads/show', ['id' => $lead['id']]) }}">{{ $lead['full_name'] }}</a></div>
                    <div class="at-feed-sub">{{ $lead['company_name'] ?: 'Direct' }} &middot; {{ ucfirst($lead['status']) }}</div>
                  </div>
                  <strong style="font-size:12px;font-variant-numeric:tabular-nums;white-space:nowrap;">{{ format_money($lead['estimated_value']) }}</strong>
                </div>
              @endforeach
            @else
              <p style="color:var(--text-muted);margin:4px 0;font-size:12px;">No leads yet.</p>
            @endif
          </div>

          <div class="at-pane" id="atFeedAct">
            @if (!empty($recentActivities))
              @foreach (array_slice($recentActivities, 0, 5) as $act)
                <div class="at-tl-row">
                  <span class="at-dot" style="background:#10b981;margin-top:5px;"></span>
                  <div class="at-feed-main">
                    <div class="at-feed-title">{{ $act['subject'] }}</div>
                    <div class="at-feed-sub">{{ $act['user_name'] ?? 'System' }} &middot; {{ time_ago($act['created_at']) }}</div>
                  </div>
                </div>
              @endforeach
            @else
              <p style="color:var(--text-muted);margin:4px 0;font-size:12px;">No recent activity.</p>
            @endif
          </div>

          @if ($isAdmin)
            <div class="at-pane" id="atFeedSec">
              @if (!empty($secLogs))
                @foreach (array_slice($secLogs, 0, 5) as $sl)
                  @php
                    $evt = (string)($sl['event_type'] ?? 'event');
                    $bad = str_contains($evt, 'fail') || str_contains($evt, 'block');
                  @endphp
                  <div class="at-feed-row">
                    <span class="at-dot" style="background:{{ $bad ? '#f43f5e' : '#10b981' }};"></span>
                    <div class="at-feed-main">
                      <div class="at-feed-title">{{ ucwords(str_replace('_', ' ', $evt)) }}</div>
                      <div class="at-feed-sub">{{ $sl['user_name'] ?: ($sl['email'] ?: 'Guest') }} &middot; {{ $sl['ip_address'] ?: '—' }}</div>
                    </div>
                    <span style="font-size:10.5px;color:var(--text-faint);white-space:nowrap;">{{ time_ago($sl['created_at']) }}</span>
                  </div>
                @endforeach
              @else
                <p style="color:var(--text-muted);margin:4px 0;font-size:12px;">No security events yet.</p>
              @endif
            </div>
          @endif
        </div>
      </div>

      <!-- D. Admin System Pulse Micro-Card -->
      @if ($isAdmin)
        <div class="at-card at-sys-card">
          <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
            <span class="at-label">System Pulse</span>
            <span class="at-tag ok">WAF Active</span>
          </div>
          <div class="at-sys-grid">
            <div class="at-sys-item">
              <div style="font-size:10px;font-weight:700;color:var(--text-muted);text-transform:uppercase;">Workforce</div>
              <div style="font-size:14px;font-weight:800;margin-top:2px;font-variant-numeric:tabular-nums;">{{ $admActive }} / {{ count($admUsers) }}</div>
              <div style="font-size:10px;color:var(--text-muted);">{{ $admMgr }} mgr &middot; {{ $admStaff }} staff</div>
            </div>
            <div class="at-sys-item">
              <div style="font-size:10px;font-weight:700;color:var(--text-muted);text-transform:uppercase;">Backup</div>
              <div style="font-size:14px;font-weight:800;margin-top:2px;">{{ count($backupsList) }} saved</div>
              <div style="font-size:10px;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $latestBackup ? time_ago($latestBackup['created_at']) : 'None yet' }}</div>
            </div>
          </div>
          <div class="at-sys-links">
            <a href="{{ route_url('admin/users') }}">Users</a>
            <a href="{{ route_url('admin/settings') }}">Settings</a>
            <a href="{{ route_url('admin/backups') }}">Backups</a>
          </div>
        </div>
      @endif
    </aside>
  </div>
@endsection

@section('scripts')
<script>
  (function () {
    // Interactive Revenue Instrument readout
    var monthBtns = document.querySelectorAll('.at-month-btn');
    var axisLbls = document.querySelectorAll('.at-chart-axis span');
    var rMonth = document.getElementById('atReadMonth');
    var rVal = document.getElementById('atReadVal');
    var rCnt = document.getElementById('atReadCnt');

    monthBtns.forEach(function (btn, idx) {
      function select() {
        monthBtns.forEach(function (b, j) { b.classList.toggle('active', j === idx); });
        axisLbls.forEach(function (l, j) { l.classList.toggle('active', j === idx); });
        if (rMonth) rMonth.textContent = btn.getAttribute('data-at-month') || '';
        if (rVal) rVal.textContent = btn.getAttribute('data-at-val') || '';
        if (rCnt) rCnt.textContent = btn.getAttribute('data-at-cnt') || '';
      }
      btn.addEventListener('mouseenter', select);
      btn.addEventListener('focus', select);
      btn.addEventListener('click', select);
    });

    // Segmented tab switchers
    document.querySelectorAll('[data-at-tabs]').forEach(function (box) {
      var btns = box.querySelectorAll('.at-seg-btn');
      var panes = box.querySelectorAll('.at-pane');
      btns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var id = btn.getAttribute('data-at-pane');
          btns.forEach(function (b) { b.classList.toggle('active', b === btn); });
          panes.forEach(function (p) { p.classList.toggle('active', p.id === id); });
        });
      });
    });

    // Interactive 220° Outcome Chronograph Dial
    var dialSvg = document.getElementById('atDialSvg');
    var dCenter = document.getElementById('atDialCenter');
    var dKick = document.getElementById('atDialKicker');
    var dBig = document.getElementById('atDialBig');
    var dSub = document.getElementById('atDialSub');
    if (dialSvg && dCenter) {
      var ticks = dialSvg.querySelectorAll('.at-tick');
      var triBtns = document.querySelectorAll('.at-tri-btn');
      function resetDial() {
        dialSvg.classList.remove('focus');
        ticks.forEach(function (t) { t.classList.remove('hot'); });
        triBtns.forEach(function (b) { b.classList.remove('active'); });
        if (dKick) dKick.textContent = dCenter.getAttribute('data-def-kicker') || '';
        if (dBig) dBig.textContent = dCenter.getAttribute('data-def-big') || '';
        if (dSub) dSub.textContent = dCenter.getAttribute('data-def-sub') || '';
      }
      function focusSeg(seg) {
        var btn = document.querySelector('.at-tri-btn[data-seg="' + seg + '"]');
        if (!btn) return;
        dialSvg.classList.add('focus');
        ticks.forEach(function (t) { t.classList.toggle('hot', t.getAttribute('data-seg') === seg); });
        triBtns.forEach(function (b) { b.classList.toggle('active', b === btn); });
        if (dKick) dKick.textContent = btn.getAttribute('data-kicker') || '';
        if (dBig) dBig.textContent = btn.getAttribute('data-big') || '';
        if (dSub) dSub.textContent = btn.getAttribute('data-sub') || '';
      }
      triBtns.forEach(function (btn) {
        var seg = btn.getAttribute('data-seg');
        btn.addEventListener('mouseenter', function () { focusSeg(seg); });
        btn.addEventListener('focus', function () { focusSeg(seg); });
        btn.addEventListener('mouseleave', resetDial);
        btn.addEventListener('blur', resetDial);
        btn.addEventListener('click', function () { focusSeg(seg); });
      });
      ticks.forEach(function (t) {
        var seg = t.getAttribute('data-seg');
        if (seg === 'empty') return;
        t.addEventListener('mouseenter', function () { focusSeg(seg); });
        t.addEventListener('mouseleave', resetDial);
      });
    }

    // Subtle live local clock tick
    var clockEl = document.getElementById('atClock');
    if (clockEl) {
      function tick() {
        var d = new Date();
        clockEl.textContent = d.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
      }
      setInterval(tick, 30000);
    }
  })();
</script>
@endsection
